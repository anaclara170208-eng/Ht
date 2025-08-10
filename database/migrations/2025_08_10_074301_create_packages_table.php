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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('highlights')->nullable(); // Destaques do pacote
            $table->integer('duration_days'); // Duração em dias
            $table->integer('duration_nights'); // Duração em noites
            $table->decimal('price_base', 10, 2); // Preço base por pessoa
            $table->decimal('price_child', 10, 2)->nullable(); // Preço para crianças
            $table->integer('max_participants');
            $table->integer('min_participants')->default(1);
            $table->json('included_items')->nullable(); // O que está incluído
            $table->json('excluded_items')->nullable(); // O que não está incluído
            $table->json('photos')->nullable(); // Array de fotos
            $table->text('terms_conditions')->nullable(); // Termos e condições
            $table->text('cancellation_policy')->nullable(); // Política de cancelamento
            $table->boolean('featured')->default(false); // Pacote em destaque
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
