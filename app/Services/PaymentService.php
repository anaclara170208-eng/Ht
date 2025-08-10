<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Booking;
use App\Models\Gateway;
use App\Traits\Payment\DigitoPayTrait;
use App\Traits\Payment\BsPayTrait;
use App\Traits\Payment\PixupTrait;
use Illuminate\Support\Str;

class PaymentService
{
    use DigitoPayTrait, BsPayTrait, PixupTrait;

    /**
     * Gerar pagamento PIX
     */
    public function generatePixPayment(Booking $booking, string $gatewayType = 'digitopay')
    {
        $gateway = Gateway::where('name', $gatewayType)->where('active', true)->first();
        
        if (!$gateway) {
            throw new \Exception('Gateway de pagamento não encontrado ou inativo');
        }

        // Criar registro de pagamento
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'gateway_id' => $gateway->id,
            'amount' => $booking->total_amount,
            'currency' => 'BRL',
            'status' => 'pending',
            'payment_method' => 'pix',
            'transaction_id' => Str::uuid(),
            'metadata' => [
                'customer_name' => $booking->customer_name,
                'customer_email' => $booking->customer_email,
                'customer_phone' => $booking->customer_phone,
                'customer_document' => $booking->customer_document,
            ]
        ]);

        // Gerar QR Code e código PIX baseado no gateway
        switch ($gatewayType) {
            case 'digitopay':
                return $this->generateDigitoPayPixCode($payment);
            case 'bspay':
                return $this->generateBsPayPixCode($payment);
            case 'pixup':
                return $this->generatePixupPixCode($payment);
            default:
                throw new \Exception('Gateway não suportado');
        }
    }

    /**
     * Gerar código PIX com DigitoPayTrait
     */
    private function generateDigitoPayPixCode(Payment $payment)
    {
        try {
            // Adaptar para usar os métodos do DigitoPayTrait
            $pixData = $this->digitoPayRequestQrcode([
                'amount' => $payment->amount,
                'external_reference' => $payment->transaction_id,
                'customer' => [
                    'name' => $payment->metadata['customer_name'],
                    'email' => $payment->metadata['customer_email'],
                    'phone' => $payment->metadata['customer_phone'],
                    'document' => $payment->metadata['customer_document'],
                ]
            ]);

            $payment->update([
                'pix_code' => $pixData['pix_code'] ?? null,
                'qr_code' => $pixData['qr_code'] ?? null,
                'external_id' => $pixData['external_id'] ?? null,
            ]);

            return $payment;
        } catch (\Exception $e) {
            $payment->update(['status' => 'failed']);
            throw $e;
        }
    }

    /**
     * Gerar código PIX com BsPayTrait
     */
    private function generateBsPayPixCode(Payment $payment)
    {
        try {
            // Adaptar para usar os métodos do BsPayTrait
            $pixData = $this->bsPayRequestQrcode([
                'amount' => $payment->amount,
                'external_reference' => $payment->transaction_id,
                'customer' => [
                    'name' => $payment->metadata['customer_name'],
                    'email' => $payment->metadata['customer_email'],
                    'phone' => $payment->metadata['customer_phone'],
                    'document' => $payment->metadata['customer_document'],
                ]
            ]);

            $payment->update([
                'pix_code' => $pixData['pix_code'] ?? null,
                'qr_code' => $pixData['qr_code'] ?? null,
                'external_id' => $pixData['external_id'] ?? null,
            ]);

            return $payment;
        } catch (\Exception $e) {
            $payment->update(['status' => 'failed']);
            throw $e;
        }
    }

    /**
     * Gerar código PIX com PixupTrait
     */
    private function generatePixupPixCode(Payment $payment)
    {
        try {
            // Adaptar para usar os métodos do PixupTrait
            $pixData = $this->pixupRequestQrcode([
                'amount' => $payment->amount,
                'external_reference' => $payment->transaction_id,
                'customer' => [
                    'name' => $payment->metadata['customer_name'],
                    'email' => $payment->metadata['customer_email'],
                    'phone' => $payment->metadata['customer_phone'],
                    'document' => $payment->metadata['customer_document'],
                ]
            ]);

            $payment->update([
                'pix_code' => $pixData['pix_code'] ?? null,
                'qr_code' => $pixData['qr_code'] ?? null,
                'external_id' => $pixData['external_id'] ?? null,
            ]);

            return $payment;
        } catch (\Exception $e) {
            $payment->update(['status' => 'failed']);
            throw $e;
        }
    }

    /**
     * Verificar status do pagamento
     */
    public function checkPaymentStatus(Payment $payment)
    {
        $gateway = $payment->gateway;
        
        switch ($gateway->name) {
            case 'digitopay':
                return $this->checkDigitoPayStatus($payment);
            case 'bspay':
                return $this->checkBsPayStatus($payment);
            case 'pixup':
                return $this->checkPixupStatus($payment);
            default:
                throw new \Exception('Gateway não suportado');
        }
    }

    /**
     * Processar webhook de confirmação de pagamento
     */
    public function processWebhook(array $data, string $gatewayType)
    {
        switch ($gatewayType) {
            case 'digitopay':
                return $this->processDigitoPayWebhook($data);
            case 'bspay':
                return $this->processBsPayWebhook($data);
            case 'pixup':
                return $this->processPixupWebhook($data);
            default:
                throw new \Exception('Gateway não suportado');
        }
    }

    /**
     * Confirmar pagamento e atualizar reserva
     */
    public function confirmPayment(Payment $payment)
    {
        $payment->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        $booking = $payment->booking;
        $booking->update([
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);

        // Aqui você pode adicionar lógica adicional como:
        // - Enviar email de confirmação
        // - Notificar administradores
        // - Atualizar estoque/disponibilidade
        
        return $booking;
    }
}

