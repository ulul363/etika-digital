<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Consultation;
use Faker\Factory as Faker;
use Carbon\Carbon;

class ConsultationSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Ambil semua user & konsultan
        $users = User::where('role', 'user')->get();
        $consultants = User::where('role', 'konsultan')->get();

        if ($users->isEmpty() || $consultants->isEmpty()) {
            $this->command->info('Belum ada user atau konsultan. Jalankan UserSeeder dulu!');
            return;
        }

        // Template pertanyaan
        $questions = [
            'Bagaimana cara melindungi data pribadi di media sosial?',
            'Apa yang harus dilakukan jika saya menjadi korban cyberbullying?',
            'Apakah membagikan foto teman tanpa izin termasuk pelanggaran etika?',
            'Bagaimana cara menghadapi komentar kasar di internet?',
            'Apa saja batasan privasi dalam grup WhatsApp?',
            'Bagaimana cara mengenali hoaks sebelum membagikan informasi?',
            'Apakah stalking di media sosial termasuk pelanggaran?',
        ];

        // Template jawaban konsultan
        $answers = [
            'Selalu aktifkan pengaturan privasi dan gunakan password kuat.',
            'Jangan balas komentar negatif, simpan bukti, dan laporkan ke platform.',
            'Ya, sebaiknya selalu minta izin sebelum membagikan foto orang lain.',
            'Tetap sopan dan jangan membalas dengan kasar, gunakan fitur block jika perlu.',
            'Hindari membagikan informasi pribadi anggota grup tanpa izin.',
            'Cek sumber informasi sebelum membagikan, gunakan situs pemeriksa fakta.',
            'Memantau tanpa izin bisa dianggap pelanggaran privasi, hindari tindakan ini.',
        ];

        foreach (range(1, 30) as $i) {
            $user = $users->random();
            $consultant = $consultants->random();

            $question = $faker->randomElement($questions);
            $createdAt = $faker->dateTimeBetween('-2 months', 'now');

            // 50% pertanyaan sudah dijawab (done), 50% pending
            $hasAnswer = $faker->boolean(50);

            // Jika sudah dijawab, beri timestamp jawaban acak 1-72 jam setelah pertanyaan
            $answer = $hasAnswer
                ? $faker->randomElement($answers)
                : null;

            $answeredAt = $hasAnswer
                ? Carbon::parse($createdAt)->addHours(rand(1, 72))
                : null;

            Consultation::create([
                'user_id' => $user->id,
                'konsultan_id' => $consultant->id,
                'question' => $question,
                'answer' => $answer,
                'status' => $hasAnswer ? 'done' : 'pending',
                'created_at' => $createdAt,
                'updated_at' => $answeredAt ?? $createdAt,
            ]);
        }

        $this->command->info('ConsultationSeeder selesai: Data pending & done sudah siap.');
    }
}
