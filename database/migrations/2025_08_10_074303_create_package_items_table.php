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
        Schema::create('package_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->onDelete('cascade');
            $table->string('item_type'); // 'hotel', 'room', 'tour', 'transport', 'meal', 'extra'
            $table->unsignedBigInteger('item_id')->nullable(); // ID do item (hotel, room, tour, etc.)
            $table->string('item_name'); // Nome do item para casos customizados
            $table->text('description')->nullable();
            $table->integer('day_number')->nullable(); // Em qual dia do pacote
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->decimal('additional_price', 10, 2)->default(0); // Preço adicional
            $table->boolean('required')->default(true); // Se é obrigatório ou opcional
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_items');
    }
};
