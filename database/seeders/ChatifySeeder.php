<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ChMessage;
use Carbon\Carbon;

class ChatifySeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Ambil user
        $konsultan = User::where('email', 'konsultan@example.com')->first();
        $userBiasa = User::where('email', 'user@example.com')->first();

        if (!$konsultan || !$userBiasa) {
            $this->command->info('Konsultan atau user biasa belum ada. Jalankan UserSeeder dulu!');
            return;
        }

        // Buat percakapan awal supaya muncul di kontak
        ChMessage::create([
            'from_id' => $userBiasa->id,
            'to_id' => $konsultan->id,
            'body' => 'Halo Konsultan! Saya ingin konsultasi.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        ChMessage::create([
            'from_id' => $konsultan->id,
            'to_id' => $userBiasa->id,
            'body' => 'Halo! Silakan sampaikan pertanyaanmu.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->command->info('ChatifySeeder selesai dijalankan.');
    }
}
