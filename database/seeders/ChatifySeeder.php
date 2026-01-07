<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ChMessage;
use Carbon\Carbon;
use Faker\Factory as Faker;

class ChatifySeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $now = Carbon::now();

        // Ambil semua user & konsultan
        $users = User::where('role', 'user')->get();
        $consultants = User::where('role', 'konsultan')->get();

        if ($users->isEmpty() || $consultants->isEmpty()) {
            $this->command->info('Belum ada user atau konsultan. Jalankan UserSeeder dulu!');
            return;
        }

        // Beberapa contoh template pesan realistis
        $userMessages = [
            'Halo, saya ingin bertanya tentang privasi di media sosial.',
            'Apakah aman membagikan foto teman di grup WhatsApp?',
            'Bagaimana jika saya menerima komentar negatif dari teman?',
            'Apakah saya harus membalas komentar kasar di forum?',
            'Bagaimana cara melindungi data pribadi saya dengan benar?',
        ];

        $consultantReplies = [
            'Halo! Tentu, silakan sampaikan pertanyaanmu.',
            'Pastikan selalu meminta izin sebelum membagikan foto orang lain.',
            'Sebaiknya jangan membalas komentar negatif, simpan bukti dan laporkan jika perlu.',
            'Gunakan pengaturan privasi dan filter notifikasi agar aman.',
            'Anda bisa aktifkan autentikasi dua faktor untuk akun penting.',
        ];

        // Buat percakapan acak setiap user dengan random konsultan
        foreach ($users as $user) {
            $assignedConsultant = $consultants->random();

            // Jumlah pesan per user random 3-7
            $messageCount = rand(3, 7);

            $lastMessageTime = $faker->dateTimeBetween('-1 month', 'now');

            for ($i = 0; $i < $messageCount; $i++) {
                $isFromUser = $faker->boolean(50);

                $body = $isFromUser
                    ? $faker->randomElement($userMessages)
                    : $faker->randomElement($consultantReplies);

                ChMessage::create([
                    'from_id' => $isFromUser ? $user->id : $assignedConsultant->id,
                    'to_id' => $isFromUser ? $assignedConsultant->id : $user->id,
                    'body' => $body,
                    'created_at' => $lastMessageTime,
                    'updated_at' => $lastMessageTime,
                ]);

                // waktu tiap pesan selanjutnya acak 1-48 jam dari pesan sebelumnya
                $lastMessageTime = Carbon::parse($lastMessageTime)->addHours(rand(1, 48));
            }
        }

        $this->command->info('ChatifySeeder advanced selesai dijalankan. Pesan realistis, bukan Lorem Ipsum!');
    }
}
