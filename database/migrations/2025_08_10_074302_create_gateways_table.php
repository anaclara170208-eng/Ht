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
        Schema::create('gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // digitopay, bspay, pixup
            $table->string('display_name'); // Nome para exibição
            $table->boolean('active')->default(false);
            $table->json('config')->nullable(); // Configurações específicas do gateway
            
            // Campos específicos para DigitoPayTrait
            $table->string('digitopay_uri')->nullable();
            $table->string('digitopay_cliente_id')->nullable();
            $table->string('digitopay_cliente_secret')->nullable();
            
            // Campos específicos para BsPayTrait
            $table->string('bspay_uri')->nullable();
            $table->string('bspay_cliente_id')->nullable();
            $table->string('bspay_cliente_secret')->nullable();
            
            // Campos específicos para PixupTrait
            $table->string('pixup_uri')->nullable();
            $table->string('pixup_cliente_id')->nullable();
            $table->string('pixup_cliente_secret')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gateways');
    }
};
