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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'manager', 'customer'])->default('customer')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->string('cpf')->nullable()->after('phone');
            $table->text('address')->nullable()->after('cpf');
            $table->boolean('active')->default(true)->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'cpf', 'address', 'active']);
        });
    }
};
