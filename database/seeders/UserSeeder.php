<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => 1,
            'last_login_at' => now(),  // Menggunakan is_active yang boolean
        ]);

        // Konsultan
        User::create([
            'name' => 'Konsultan Etika',
            'email' => 'konsultan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'konsultan',
            'is_active' => 1,
            'last_login_at' => now(),  // Menggunakan is_active yang boolean
        ]);

        // USER BIASA
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'is_active' => 1, 
            'last_login_at' => now(), // Menggunakan is_active yang boolean
        ]);

        User::create([
            'name' => 'Ulul',
            'email' => 'ulul@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'is_active' => 1, 
            'last_login_at' => now(), // Menggunakan is_active yang boolean
        ]);
    }
}
