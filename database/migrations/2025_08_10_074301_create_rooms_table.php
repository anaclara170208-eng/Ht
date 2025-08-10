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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description');
            $table->enum('type', ['single', 'double', 'triple', 'suite', 'family']);
            $table->integer('capacity'); // Número de pessoas
            $table->decimal('price_per_night', 10, 2);
            $table->json('amenities')->nullable(); // Comodidades do quarto
            $table->json('photos')->nullable(); // Array de fotos
            $table->integer('quantity')->default(1); // Quantidade de quartos deste tipo
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
