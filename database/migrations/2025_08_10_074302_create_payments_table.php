<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->string('payment_id')->unique(); // ID do pagamento no gateway
            $table->string('gateway'); // digitopay, bspay, pixup, etc.
            $table->enum('method', ['pix'])->default('pix'); // Apenas PIX
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('BRL');
            $table->enum('status', ['pending', 'paid', 'failed', 'cancelled', 'expired'])->default('pending');
            $table->json('payload')->nullable(); // Dados do gateway (QR code, etc.)
            $table->string('reference_code')->nullable(); // Código de referência
            $table->string('qr_code_path')->nullable(); // Caminho para o QR code
            $table->text('pix_copy_paste')->nullable(); // Código PIX copia e cola
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->json('webhook_data')->nullable(); // Dados recebidos via webhook
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
