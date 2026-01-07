<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */
        User::create([
            'name' => 'Admin Digital SafeHouse',
            'email' => 'admin@digitalsafehouse.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
            'last_login_at' => now(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | KONSULTAN
        |--------------------------------------------------------------------------
        */
        $konsultans = [
            [
                'name' => 'Dr. Andi Pratama',
                'email' => 'andi.konsultan@digitalsafehouse.id',
            ],
            [
                'name' => 'Siti Rahmawati, M.Kom',
                'email' => 'siti.konsultan@digitalsafehouse.id',
            ],
        ];

        foreach ($konsultans as $konsultan) {
            User::create([
                'name' => $konsultan['name'],
                'email' => $konsultan['email'],
                'password' => Hash::make('password123'),
                'role' => 'konsultan',
                'is_active' => true,
                'last_login_at' => $faker->dateTimeBetween('-7 days', 'now'),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | USER BIASA (BANYAK + REALISTIS)
        |--------------------------------------------------------------------------
        */
        foreach (range(1, 20) as $i) {
            User::create([
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'password' => Hash::make('password123'),
                'role' => 'user',
                'is_active' => $faker->boolean(90), 
                'last_login_at' => $faker->dateTimeBetween('-1 month', 'now'),
            ]);
        }
    }
}
