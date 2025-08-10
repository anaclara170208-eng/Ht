<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@turismo.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '(11) 99999-9999',
            'cpf' => '123.456.789-00',
            'address' => 'Rua das Flores, 123 - São Paulo, SP',
            'active' => true,
        ]);

        // Manager user
        User::create([
            'name' => 'Gerente',
            'email' => 'gerente@turismo.com',
            'password' => Hash::make('gerente123'),
            'role' => 'manager',
            'phone' => '(11) 88888-8888',
            'cpf' => '987.654.321-00',
            'address' => 'Av. Paulista, 456 - São Paulo, SP',
            'active' => true,
        ]);

        // Customer users
        User::create([
            'name' => 'João Silva',
            'email' => 'joao@email.com',
            'password' => Hash::make('123456'),
            'role' => 'customer',
            'phone' => '(11) 77777-7777',
            'cpf' => '111.222.333-44',
            'address' => 'Rua dos Clientes, 789 - São Paulo, SP',
            'active' => true,
        ]);

        User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@email.com',
            'password' => Hash::make('123456'),
            'role' => 'customer',
            'phone' => '(11) 66666-6666',
            'cpf' => '555.666.777-88',
            'address' => 'Av. dos Turistas, 321 - Rio de Janeiro, RJ',
            'active' => true,
        ]);
    }
}
