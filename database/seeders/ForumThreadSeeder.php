<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ForumThread;
use App\Models\User;
use Faker\Factory as Faker;

class ForumThreadSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Ambil semua user biasa
        $users = User::where('role', 'user')->get();

        // Topik khusus etika digital
        $titles = [
            'Apakah membagikan foto orang lain tanpa izin melanggar etika digital?',
            'Bagaimana cara melindungi data pribadi di media sosial?',
            'Apakah komentar kasar di internet bisa dipidanakan?',
            'Etika menggunakan screenshot percakapan pribadi',
            'Bagaimana menghadapi cyberbullying secara etis?',
            'Batasan privasi dalam grup WhatsApp',
            'Apakah stalking di media sosial termasuk pelanggaran?',
            'Etika menyebarkan berita yang belum tentu benar',
        ];

        foreach (range(1, 25) as $i) {
            ForumThread::create([
                'user_id' => $users->random()->id,
                'title' => $faker->randomElement($titles),
                'content' => $faker->paragraphs(3, true),
                'is_anonymous' => $faker->boolean(40), // 40% anonim
                'status' => $faker->boolean(15) ? 'locked' : 'active', // 15% dilock
                'created_at' => $faker->dateTimeBetween('-2 months', 'now'),
            ]);
        }
    }
}
