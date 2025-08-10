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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->text('itinerary')->nullable(); // Roteiro detalhado
            $table->integer('duration_hours'); // Duração em horas
            $table->decimal('price_per_person', 10, 2);
            $table->json('schedule')->nullable(); // Horários disponíveis
            $table->integer('max_participants');
            $table->integer('min_participants')->default(1);
            $table->string('difficulty_level')->nullable(); // Fácil, Médio, Difícil
            $table->string('category')->nullable(); // Aventura, Cultural, Gastronômico, etc.
            $table->json('included_items')->nullable(); // O que está incluído
            $table->json('excluded_items')->nullable(); // O que não está incluído
            $table->json('photos')->nullable(); // Array de fotos
            $table->string('meeting_point')->nullable(); // Ponto de encontro
            $table->text('requirements')->nullable(); // Requisitos especiais
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
