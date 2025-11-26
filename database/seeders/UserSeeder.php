<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@zapos.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true
        ]);

        // Kasir 1
        User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir1@zapos.com',
            'password' => Hash::make('kasir123'),
            'role' => 'cashier',
            'is_active' => true
        ]);

        // Kasir 2
        User::create([
            'name' => 'Kasir 2',
            'email' => 'kasir2@zapos.com',
            'password' => Hash::make('kasir123'),
            'role' => 'cashier',
            'is_active' => true
        ]);

        // Customer
        User::create([
            'name' => 'Customer Test',
            'email' => 'customer@zapos.com',
            'password' => Hash::make('customer123'),
            'role' => 'customer',
            'is_active' => true
        ]);
    }
}