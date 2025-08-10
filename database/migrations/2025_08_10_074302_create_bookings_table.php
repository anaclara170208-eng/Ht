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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number')->unique(); // Número da reserva
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('package_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('adults')->default(1);
            $table->integer('children')->default(0);
            $table->decimal('subtotal', 10, 2); // Subtotal sem extras
            $table->decimal('extras_total', 10, 2)->default(0); // Total dos extras
            $table->decimal('total_amount', 10, 2); // Valor total
            $table->enum('status', ['pending', 'confirmed', 'paid', 'cancelled', 'refunded'])->default('pending');
            $table->json('selected_extras')->nullable(); // Extras selecionados
            $table->json('customer_data')->nullable(); // Dados do cliente no momento da reserva
            $table->string('voucher_code')->nullable(); // Código do voucher
            $table->text('special_requests')->nullable(); // Solicitações especiais
            $table->text('notes')->nullable(); // Observações internas
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
