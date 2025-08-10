<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Gerar pagamento PIX para uma reserva
     */
    public function generatePix(Request $request, Booking $booking)
    {
        try {
            $request->validate([
                'gateway' => 'required|string|in:digitopay,bspay,pixup'
            ]);

            $payment = $this->paymentService->generatePixPayment(
                $booking, 
                $request->input('gateway', 'digitopay')
            );

            return response()->json([
                'success' => true,
                'payment' => [
                    'id' => $payment->id,
                    'transaction_id' => $payment->transaction_id,
                    'amount' => $payment->amount,
                    'pix_code' => $payment->pix_code,
                    'qr_code' => $payment->qr_code,
                    'status' => $payment->status,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erro ao gerar pagamento PIX: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar pagamento PIX: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verificar status do pagamento
     */
    public function checkStatus(Payment $payment)
    {
        try {
            $status = $this->paymentService->checkPaymentStatus($payment);

            return response()->json([
                'success' => true,
                'payment' => [
                    'id' => $payment->id,
                    'status' => $payment->status,
                    'paid_at' => $payment->paid_at,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erro ao verificar status do pagamento: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao verificar status do pagamento'
            ], 500);
        }
    }

    /**
     * Webhook para DigitoPayTrait
     */
    public function digitoPayWebhook(Request $request)
    {
        try {
            Log::info('DigitoPayTrait Webhook recebido', $request->all());

            $result = $this->paymentService->processWebhook(
                $request->all(), 
                'digitopay'
            );

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            Log::error('Erro no webhook DigitoPayTrait: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    /**
     * Webhook para BsPayTrait
     */
    public function bsPayWebhook(Request $request)
    {
        try {
            Log::info('BsPayTrait Webhook recebido', $request->all());

            $result = $this->paymentService->processWebhook(
                $request->all(), 
                'bspay'
            );

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            Log::error('Erro no webhook BsPayTrait: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    /**
     * Webhook para PixupTrait
     */
    public function pixupWebhook(Request $request)
    {
        try {
            Log::info('PixupTrait Webhook recebido', $request->all());

            $result = $this->paymentService->processWebhook(
                $request->all(), 
                'pixup'
            );

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            Log::error('Erro no webhook PixupTrait: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    /**
     * Página de checkout com PIX
     */
    public function checkout(Booking $booking)
    {
        return view('checkout.pix', compact('booking'));
    }

    /**
     * Página de confirmação de pagamento
     */
    public function confirmation(Payment $payment)
    {
        return view('checkout.confirmation', compact('payment'));
    }
}
