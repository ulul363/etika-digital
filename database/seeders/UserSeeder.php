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
            'status' => 'active',
        ]);

        // konsultan
        User::create([
            'name' => 'konsultan Etika',
            'email' => 'konsultan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'konsultan',
            'status' => 'active',
        ]);

        // USER BIASA
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Ulul',
            'email' => 'ulul@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status' => 'active',
        ]);
    }
}
