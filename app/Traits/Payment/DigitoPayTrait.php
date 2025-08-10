<?php

namespace App\Traits\Payment;

use App\Models\AffiliateHistory;
use App\Models\Deposit;
use App\Models\DigitoPayPayment;
use App\Models\Gateway;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Models\DepositBonusConfiguration;
use App\Notifications\NewDepositNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use App\Helpers\Core as Helper;
use App\Services\TelegramService;

trait DigitoPayTrait
{
    /**
     * @var string $bearerToken
     * @var string $uri
     */
    protected static string $bearerToken;
    protected static string $uri;

    /**
     * Generate Credentials
     * Metodo para gerar credenciais
     */
    private static function digitoPayGenerateCredentials()
    {
        $setting = Gateway::first();
        if (!empty($setting)) {
            self::$uri = $setting->digitopay_uri;
            $clientId = $setting->digitopay_cliente_id;
            $clienteSecret = $setting->digitopay_cliente_secret;

            self::$bearerToken = Http::post(self::$uri.'api/token/api', [
                "clientId" => $clientId,
                "secret" => $clienteSecret
            ])->object()->accessToken;
        }
    }

    /**
     * Request QRCODE
     * Metodo para solicitar uma QRCODE PIX
     *
     * @param $request
     * @return array
     */
    public static function digitoPayRequestQrcode($request)
    {
        $setting = Helper::getSetting();
        $rules = [
            'amount' => ['required', 'numeric', 'min:'.$setting->min_deposit, 'max:'.$setting->max_deposit],
            'cpf'    => ['required', 'string', 'max:255'],
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        self::digitoPayGenerateCredentials();

        $response = Http::withToken(self::$bearerToken)->post(self::$uri.'api/deposit', [
            "dueDate" => Carbon::now()->addDay(),
            "paymentOptions" => ["PIX"],
            "person" => [
                "cpf" => Helper::soNumero($request->cpf),
                "name" => auth('api')->user()->name,
            ],
            "value" => $request->amount
        ]);

        if ($response->successful()) {
            $responseData = $response->json();
            self::digitoPayGenerateTransaction($responseData['id'], Helper::amountPrepare($request->amount), $request->accept_bonus); // gerando histórico
            self::digitoPayGenerateDeposit($responseData['id'], Helper::amountPrepare($request->amount)); // gerando depósito

            return [
                'status' => true,
                'idTransaction' => $responseData['id'],
                'qrcode' => $responseData['pixCopiaECola']
            ];
        }

        return [
            'status' => false,
        ];
    }

    /**
     * Consult Status Transaction
     * Consultar o status da transação
     *
     * @param $request
     * @return \Illuminate\Http\JsonResponse
     */
    public static function digitoPayConsultStatusTransaction($request)
    {
        self::digitoPayGenerateCredentials();

        $maxAttempts = 3;
        $attempts = 0;

        while ($attempts < $maxAttempts) {
            $response = Http::withToken(self::$bearerToken)->get(self::$uri.'api/status/'.$request->idTransaction);
            if ($response->successful()) {
                $responseData = $response->object();

                if ($responseData == "REALIZADO") {
                    if (self::digitoPayFinalizePayment($request->idTransaction)) {
                        return response()->json(['status' => 'PAID']);
                    }

                    return response()->json(['status' => $responseData]);
                }

                if ($responseData == "PENDENTE") {
                    // Aguarde 5 segundos antes de verificar novamente
                    sleep(5);
                    $attempts++;
                    continue;
                }

                return response()->json(['status' => $responseData]);
            }

            $attempts++;

            // Aguarde 5 segundos antes de tentar novamente
            sleep(5);
        }

        return response()->json(['error' => 'Failed to retrieve transaction status after '.$maxAttempts.' attempts'], 500);
    }

    /**
     * @param $idTransaction
     * @return bool
     */
public static function digitoPayFinalizePayment($idTransaction): bool
{
    $transaction = Transaction::where('payment_id', $idTransaction)->where('status', 0)->first();
    $setting = Helper::getSetting();

    try {
        if (!empty($transaction)) {
            $user = User::find($transaction->user_id);

            if (!empty($user)) {
                $wallet = Wallet::where('user_id', $transaction->user_id)->first();

                if (!empty($wallet)) {
                    $bonus = 0;
                    $depositAmount = $transaction->price;

                    // Calcular o bônus conforme as configurações do painel admin
                    $bonusConfig = DepositBonusConfiguration::first();
                    if ($bonusConfig && $bonusConfig->enable_deposit_bonus && $transaction->accept_bonus) {
                        $bonusPercentage = 0;
                        foreach ($bonusConfig->deposit_bonus_percentages as $range) {
                            if ($depositAmount >= $range['min_value'] && $depositAmount <= $range['max_value']) {
                                $bonusPercentage = $range['percentage'];
                                break;
                            }
                        }

                        if ($bonusPercentage > 0) {
                            $bonus = ($depositAmount * $bonusPercentage) / 100;
                        }
                    }

                    // Adicionar o valor depositado ao balance
                    $wallet->increment('balance', $depositAmount);

                    // Adicionar o bônus ao balance_bonus
                    if ($bonus > 0) {
                        $wallet->increment('balance_bonus', $bonus);

                        if (!$setting->disable_rollover) {
                            $wallet->increment('balance_bonus_rollover', $bonus * $bonusConfig->rollover_multiplier);
                        }
                    }

                    // Atualizar o rollover do depósito, se necessário
                    if (!$setting->disable_rollover) {
                        $wallet->increment('balance_deposit_rollover', ($depositAmount * intval($setting->rollover_deposit)));
                    }

                    // Acumular bônus VIP (apenas com o valor depositado, sem contar o bônus)
                    Helper::payBonusVip($wallet, $depositAmount);

                    // Atualizar o status da transação para concluído
                    if ($transaction->update(['status' => 1])) {
                        // Envia a notificação para o Telegram do admin
                        $telegramService = new TelegramService();
                        $message = "{$user->name} fez um depósito de {$transaction->symbol} {$depositAmount}";
                        if ($bonus > 0) {
                            $message .= " e recebeu um bônus de {$transaction->symbol} {$bonus}";
                        }
                        $telegramService->sendMessage($message);

                        $deposit = Deposit::where('payment_id', $idTransaction)->where('status', 0)->first();

                        if (!empty($deposit)) {
                            // Fazer o depósito em CPA (usando apenas o valor depositado, sem o bônus)
                            $affHistoryCPA = AffiliateHistory::where('user_id', $user->id)
                                ->where('commission_type', 'cpa')
                                ->first();

                            if (!empty($affHistoryCPA)) {
                                $affHistoryCPA->increment('deposited_amount', $depositAmount);

                                $sponsorCpa = User::find($user->inviter);

                                if (!empty($sponsorCpa) && $affHistoryCPA->status == 'pendente') {
                                    if ($affHistoryCPA->deposited_amount >= $sponsorCpa->affiliate_baseline || $deposit->amount >= $sponsorCpa->affiliate_baseline) {
                                        $walletCpa = Wallet::where('user_id', $affHistoryCPA->inviter)->first();

                                        if (!empty($walletCpa)) {
                                            $walletCpa->increment('refer_rewards', $sponsorCpa->affiliate_cpa);
                                            $affHistoryCPA->update(['status' => 1, 'commission_paid' => $sponsorCpa->affiliate_cpa]);
                                        }
                                    }
                                }
                            }

                            if ($deposit->update(['status' => 1])) {
                                $admins = User::where('role_id', 0)->get();

                                foreach ($admins as $admin) {
                                    $admin->notify(new NewDepositNotification($user->name, $depositAmount, $bonus));
                                }

                                return true;
                            }
                        }
                    }
                }
            }
        }

        return false;
    } catch (\Exception $e) {
        \Log::error('Error in digitoPayFinalizePayment: ' . $e->getMessage());
        return false;
    }
}
    /**
     * @param $idTransaction
     * @param $amount
     * @return void
     */
    private static function digitoPayGenerateDeposit($idTransaction, $amount)
    {
        $userId = auth('api')->user()->id;
        $wallet = Wallet::where('user_id', $userId)->first();

        Deposit::create([
            'payment_id' => $idTransaction,
            'user_id' => $userId,
            'amount' => $amount,
            'type' => 'pix',
            'currency' => $wallet->currency,
            'symbol' => $wallet->symbol,
            'status' => 0
        ]);
    }

    /**
     * @param $idTransaction
     * @param $amount
     * @param $accept_bonus
     * @return void
     */
    private static function digitoPayGenerateTransaction($idTransaction, $amount, $accept_bonus)
    {
        $setting = Helper::getSetting();

        Transaction::create([
            'payment_id' => $idTransaction,
            'user_id' => auth('api')->user()->id,
            'payment_method' => 'pix',
            'price' => $amount,
            'currency' => $setting->currency_code,
            'accept_bonus' => $accept_bonus,
            'status' => 0
        ]);
    }

    /**
     * @param array $array
     * @return bool
     */
    public static function digitoPayPixCashOut(array $array): bool
    {
        self::digitoPayGenerateCredentials();

        $response = Http::withToken(self::$bearerToken)->post(self::$uri.'api/withdraw', [
            "paymentOptions" => ["PIX"],
            "person" => [
                "pixKeyTypes" => self::FormatPixType($array['pix_type']),
                "pixKey" => $array['pix_key']
            ],
            "value" => $array['amount']
        ]);

        if ($response->successful()) {
            $responseData = $response->json();
            $digitoPayPayment = DigitoPayPayment::lockForUpdate()->find($array['digitoPayPayment_id']);
            if (!empty($digitoPayPayment)) {
                if ($digitoPayPayment->update(['status' => 1, 'payment_id' => $responseData['id']])) {
                    return true;
                }
                return false;
            }
            return $responseData['success'];
        }
        return false;
    }

    /**
     * @param $type
     * @return string|null
     */
    private static function FormatPixType($type): ?string
    {
        switch ($type) {
            case 'email':
                return 'EMAIL';
            case 'document':
                return strlen($type) == 11 ? 'CPF' : (strlen($type) == 14 ? 'CNPJ' : null);
            case 'randomKey':
                return 'EVP';
            case 'phoneNumber':
                return 'PHONE';
            default:
                return null;
        }
    }
}