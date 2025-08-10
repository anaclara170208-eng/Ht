<?php

namespace App\Traits\Payment;

use App\Models\AffiliateHistory;
use App\Models\Deposit;
use App\Models\GamesKey;
use App\Models\Gateway;
use App\Models\Setting;
use App\Models\PixupPayment;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
//use App\Notifications\NewDepositNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use App\Helpers\Core as Helper;
use Illuminate\Support\Facades\Log;
trait PixupTrait
{
    protected static string $uri;
    protected static string $clienteId;
    protected static string $clienteSecret;

    private static function generateCredentials()
    {
        $setting = Gateway::first();
        if (!empty($setting)) {
            self::$uri = $setting->pixup_uri;
            self::$clienteId = $setting->pixup_cliente_id;
            self::$clienteSecret = $setting->pixup_cliente_secret;

            return self::authentication();
        }

        return false;
    }

    private static function authentication()
    {
        $client_id      = self::$clienteId;
        $client_secret  = self::$clienteSecret;
        $credentials = base64_encode($client_id . ":" . $client_secret);

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $credentials
        ])->asForm()->post('https://api.pixupbr.com/v2/oauth/token', [
            'grant_type' => 'client_credentials',
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return $data['access_token'];
        } else {
            self::$statusCode = $response->status();
            self::$errorBody = $response->body();
            return false;
        }
    }

    public static function requestQrcodePixUp($request)
    {
        \Log::info('Iniciando a requisição para gerar QR Code no PixUp.', [
            'request' => $request->all()
        ]);
    
        if ($access_token = self::generateCredentials()) {
            \Log::info('Credenciais geradas com sucesso.', [
                'access_token' => $access_token
            ]);
    
            $setting = \Helper::getSetting();
            \Log::info('Configurações recuperadas.', [
                'min_deposit' => $setting->min_deposit,
                'max_deposit' => $setting->max_deposit,
            ]);
    
            $rules = [
                'amount' => ['required', 'max:' . $setting->max_deposit, 'min:' . $setting->min_deposit],
                'cpf'    => ['required', 'max:255'],
            ];
    
            $postback = env('APP_URL') . "/pixup/callback";
            $code = "OCPG";
            $email = auth('api')->user()->email ?? auth('api')->user()->name . $code . "@gmail.com";
    
            $parameters = [
                'amount' => \Helper::amountPrepare($request->amount),
                "external_id" => auth('api')->user()->id,
                "payerQuestion" => "Pagamento referente ao serviço/produto X",
                "payer" => [
                    "name" => auth('api')->user()->name,
                    "document" => \Helper::soNumero($request->cpf),
                    "email" => $email
                ],
                "postbackUrl" => $postback
            ];
    
            \Log::info('Parâmetros da requisição preparados.', [
                'parameters' => $parameters
            ]);
    
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $access_token,
                'Content-Type' => 'application/json',
            ])->post('https://api.pixupbr.com/v2/pix/qrcode', $parameters);
    
            $idUnico = uniqid();
            \Log::info('Requisição enviada para o PixUp.', [
                'response_status' => $response->status()
            ]);
    
            if ($response->successful()) {
                $responseData = $response->json();
                \Log::info('QR Code gerado com sucesso.', [
                    'transactionId' => $responseData['transactionId'],
                    'qrcode' => $responseData['qrcode']
                ]);
    
                self::generateTransaction($responseData['transactionId'], \Helper::amountPrepare($request->amount), $idUnico);
                self::generateDeposit($responseData['transactionId'], \Helper::amountPrepare($request->amount));
    
                return [
                    'status' => true,
                    'qrcode' => $responseData['qrcode']
                ];
            } else {
                self::$statusCode = $response->status();
                self::$errorBody = $response->body();
                \Log::error('Erro ao gerar QR Code.', [
                    'status' => self::$statusCode,
                    'body' => self::$errorBody,
                    'response' => $response->json()
                ]);
                return false;
            }
        } else {
            \Log::error('Falha ao gerar credenciais.');
            return false;
        }
    }

    public static function consultStatusTransaction($request)
    {
        $transaction = Transaction::where('id', $request->idTransaction)->first();

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 400);
        }

        if ($transaction->status == 1) {
            return response()->json(['status' => 'PAID']);
        } else {
            return response()->json(['status' => 'NO_PAID'], 400);
        }
    }
  public static function finalizePayment($idTransaction): bool
    {
        $transaction = Transaction::where('payment_id', $idTransaction)->where('status', 0)->first();

        $setting = \Helper::getSetting();

        if (!empty($transaction)) {
            $user = User::find($transaction->user_id);

            $wallet = Wallet::where('user_id', $transaction->user_id)->first();
            if (!empty($wallet)) {

                /// verifica se é o primeiro deposito
                $checkTransactions = Transaction::where('user_id', $transaction->user_id)
                    ->where('status', 1)
                    ->count();

                if ($checkTransactions == 0 || empty($checkTransactions)) {
                    if ($transaction->accept_bonus) {
                        /// pagar o bonus
                        $bonus = Helper::porcentagem_xn($setting->initial_bonus, $transaction->price);
                        $wallet->increment('balance_bonus', $bonus);

                        if (!$setting->disable_rollover) {
                            $wallet->update(['balance_bonus_rollover' => $bonus * $setting->rollover]);
                        }
                    }
                }

                /// rollover deposito
                if ($setting->disable_rollover == false) {
                    $wallet->increment('balance_deposit_rollover', ($transaction->price * intval($setting->rollover_deposit)));
                }

                /// acumular bonus
                Helper::payBonusVip($wallet, $transaction->price);

                /// quando tiver desativado o rollover, ele manda o dinheiro depositado direto pra carteira de saque
                if ($setting->disable_rollover) {
                    $wallet->increment('balance_withdrawal', $transaction->price); /// carteira de saque
                } else {
                    $wallet->increment('balance', $transaction->price); /// carteira de jogos, não permite sacar
                }

                if ($transaction->update(['status' => 1])) {
                    $deposit = Deposit::where('payment_id', $idTransaction)->where('status', 0)->first();
                    if (!empty($deposit)) {
                        if ($deposit->update(['status' => 1])) {
                            $admins = User::where('role_id', 0)->get();
                            foreach ($admins as $admin) {
                                $admin->notify(new NewDepositNotification($user->name, $transaction->price));
                            }

//// fazer o deposito em cpa
try {
    \DB::beginTransaction();
    
    // Busca o patrocinador
    $sponsorCpa = User::find($user->inviter);
    
    \Log::info('Patrocinador encontrado:', [
        'id' => $sponsorCpa->id,
        'name' => $sponsorCpa->name
    ]);
    
    if (!empty($sponsorCpa)) {
        $transactionPrice = floatval($transaction->price);
        $baselineValue = floatval($setting->cpa_percentage_baseline ?? 1);
        $percentageN1 = floatval($setting->cpa_percentage_n1 ?? 50);
        $affiliateBaseline = floatval($sponsorCpa->affiliate_baseline ?? 1);
        
        \Log::info('Valores base para cálculo:', [
            'transactionPrice' => $transactionPrice,
            'baselineValue' => $baselineValue,
            'percentageN1' => $percentageN1,
            'affiliateBaseline' => $affiliateBaseline
        ]);
        
        // Verifica se já existe um registro de CPA em aberto para este usuário
        $existingAffiliateHistory = AffiliateHistory::where('user_id', $user->id)
            ->where('commission_type', 'cpa_percentage')
            ->where('status', 0)
            ->first();
        
        // Se não existe, cria um novo registro
        if (!$existingAffiliateHistory) {
            $existingAffiliateHistory = AffiliateHistory::create([
                'user_id' => $user->id,
                'inviter' => $user->inviter, // Adiciona o inviter ao criar o registro
                'commission_type' => 'cpa_percentage',
                'status' => 0,
                'deposited_amount' => 0
            ]);
        }
        
        // Registra o depósito atual para o indicado
        $existingAffiliateHistory->increment('deposited_amount', $transactionPrice);
        
        \Log::info('Depósito registrado para CPA:', [
            'tipo' => $existingAffiliateHistory->commission_type,
            'deposited_amount' => $existingAffiliateHistory->deposited_amount,
            'transaction_id' => $transaction->id
        ]);
        
        // Verifica se o depósito atinge o baseline
        if ($transactionPrice >= $affiliateBaseline) {
            // Calcula a comissão baseado no tipo
            $commissionValue = ($transactionPrice * $percentageN1) / 100;
            $metodo = 'Porcentagem';
            
            \Log::info('Comissão calculada:', [
                'valor' => $commissionValue,
                'metodo' => $metodo,
                'transaction_id' => $transaction->id
            ]);

            $walletCpa = Wallet::where('user_id', $sponsorCpa->id)->first();
            
            if (!empty($walletCpa)) {
                // Incrementa as recompensas de indicação na carteira do patrocinador
                $walletCpa->increment('refer_rewards', $commissionValue);
                
                // Atualiza o histórico atual como pago
                $existingAffiliateHistory->update([
                    'status' => 1,
                    'commission_paid' => $commissionValue,
                    'paid_at' => now(),
                    'transaction_id' => $transaction->id,
                    'payment_type' => $metodo
                ]);
                
                // Cria um novo registro para permitir futuros pagamentos
                AffiliateHistory::create([
                    'user_id' => $user->id,
                    'commission_type' => 'cpa_percentage',
                    'status' => 0,
                    'deposited_amount' => 0
                ]);

                \Log::info('Comissão paga com sucesso', [
                    'sponsor_id' => $sponsorCpa->id,
                    'commission_type' => 'cpa_percentage',
                    'commission_value' => $commissionValue,
                    'transaction_id' => $transaction->id,
                    'paid_at' => now()
                ]);
            }
        } else {
            \Log::info('Condições para pagamento de CPA não atendidas', [
                'transaction_price' => $transactionPrice,
                'baseline_value' => $baselineValue,
                'deposited_amount' => $existingAffiliateHistory->deposited_amount,
                'affiliate_baseline' => $affiliateBaseline,
                'transaction_id' => $transaction->id
            ]);
        }
    }
    
    \DB::commit();
} catch (\Exception $e) {
    \DB::rollBack();
    \Log::error('Erro ao processar CPAs:', [
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
}


                            return true;
                        }
                        return false;
                    }
                    return false;
                }
                return false;
            }
            return false;
        }
        return false;
    }

    private static function generateDeposit($idTransaction, $amount)
    {
        $userId = auth('api')->user()->id;
        $wallet = Wallet::where('user_id', $userId)->first();

        Deposit::create([
            'payment_id' => $idTransaction,
            'user_id'   => $userId,
            'amount'    => $amount,
            'type'      => 'pix',
            'currency'  => $wallet->currency,
            'symbol'    => $wallet->symbol,
            'status'    => 0
        ]);
    }

    private static function generateTransaction($idTransaction, $amount, $accept_bonus)
    {
        $setting = \Helper::getSetting();

        return Transaction::create([
            'payment_id' => $idTransaction,
            'user_id' => auth('api')->user()->id,
            'payment_method' => 'pix',
            'price' => $amount,
            'currency' => $setting->currency_code,
            'accept_bonus' => $accept_bonus,
            'status' => 0
        ]);
    }

    public static function pixCashOut(array $array): bool
    {
        try {
            if ($access_token = self::generateCredentials()) {
                Log::info('PixCashOut - Access token gerado com sucesso.', [
                    'access_token' => $access_token,
                ]);

                $pixKey = $array['pix_key'];
                $pixType = self::FormatPixTypePixUp($array['pix_type']);
                $amount = $array['amount'];

                Log::info('PixCashOut - Dados recebidos', [
                    'pix_key' => $pixKey,
                    'pix_type' => $pixType,
                    'amount' => $amount,
                ]);

                $parameters = [
                    'amount' => floatval(\Helper::amountPrepare($amount)),
                    'external_id' => $array['payment_id'],
                    'description' => 'Fazendo pagamento.',
                    'creditParty' => [
                        'key' => $pixKey,
                        'keyType' => $pixType,
                        'taxId' => '03798732493',
                    ],
                ];

                Log::info('PixCashOut - Parâmetros preparados', ['parameters' => $parameters]);

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $access_token,
                    'Content-Type' => 'application/json',
                ])->post('https://api.pixupbr.com/v2/payment/pix/send', $parameters);

                if ($response->successful()) {
                    Log::info('PixCashOut - Requisição bem-sucedida, status da resposta: ' . $response->status());
                    $responseData = $response->json();
                    Log::info('PixCashOut - Dados da resposta', ['response' => $responseData]);

                    if ($responseData['status'] === 'PROCESSING') {
                        Log::info('PixCashOut - Pagamento em processamento, transactionId: ' . $responseData['transactionId']);
                        $withdrawal = PixupPayment::find($array['payment_id']);
                        
                        if (!empty($withdrawal)) {
                            $deposit = Deposit::where('payment_id', $responseData['transactionId'])->first();
                            
                            if (!empty($deposit)) {
                                Log::info('PixCashOut - Deposit encontrado, atualizando status para 1', ['deposit_id' => $deposit->id]);
                                $deposit->update(['status' => 1]);
                            } else {
                                Log::warning('PixCashOut - Deposit não encontrado para transactionId: ' . $responseData['transactionId']);
                            }

                            $withdrawal->update([
                                'proof' => $responseData['transactionId'],
                                'status' => 1,
                            ]);
                            Log::info('PixCashOut - Withdrawal atualizado com sucesso', ['payment_id' => $array['payment_id']]);
                            return true;
                        } else {
                            Log::warning('PixCashOut - Withdrawal não encontrado para payment_id: ' . $array['payment_id']);
                            return false;
                        }
                    } else {
                        Log::error('PixCashOut - Status da resposta não é PROCESSING', ['status' => $responseData['status']]);
                        return false;
                    }
                } else {
                    Log::error('PixCashOut - Erro ao fazer requisição, status da resposta: ' . $response->status());
                    return false;
                }
            } else {
                Log::error('PixCashOut - Não foi possível gerar o access token.');
                return false;
            }
        } catch (\Exception $e) {
            Log::error('PixCashOut - Exceção capturada: ' . $e->getMessage(), [
                'exception' => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    private static function FormatPixTypePixUp($type)
    {
        switch ($type) {
            case 'email':
                return 'EMAIL';
            case 'document':
                return 'CPF';
            case 'document':
                return 'CNPJ';
            case 'randomKey':
                return 'ALEATORIA';
            case 'phoneNumber':
                return 'TELEFONE';
        }
    }
}