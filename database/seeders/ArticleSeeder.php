<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Ambil semua user (kita pakai user dengan role admin atau konsultan sebagai author)
        $authors = User::whereIn('role', ['admin', 'konsultan'])->get();

        if ($authors->isEmpty()) {
            $this->command->info('Belum ada user admin/konsultan. Jalankan UserSeeder dulu!');
            return;
        }

        $articles = [
            [
                'title' => 'Tips Menjaga Privasi di Media Sosial',
                'content' => 'Media sosial memang menyenangkan, tapi privasi harus dijaga. Pastikan untuk selalu menggunakan pengaturan privasi, jangan bagikan informasi pribadi secara sembarangan, dan hindari membagikan lokasi atau data sensitif kepada publik.',
                'category' => 'Privasi',
                'thumbnail' => 'thumb_privasi.jpg',
                'is_featured' => true,
                'status' => 'active',
            ],
            [
                'title' => 'Cara Menghadapi Cyberbullying',
                'content' => 'Jika menghadapi cyberbullying, jangan membalas dengan emosi. Simpan bukti, blok akun yang mengganggu, dan laporkan ke platform atau pihak berwenang jika perlu. Edukasi diri tentang keamanan digital akan membantu melindungi diri.',
                'category' => 'Etika Digital',
                'thumbnail' => 'thumb_cyberbullying.jpg',
                'is_featured' => false,
                'status' => 'active',
            ],
            [
                'title' => 'Etika Berbagi Konten Online',
                'content' => 'Sebelum membagikan informasi atau gambar, pastikan konten tersebut benar dan tidak merugikan orang lain. Hindari menyebarkan hoaks dan selalu cantumkan sumber yang jelas.',
                'category' => 'Etika Digital',
                'thumbnail' => 'thumb_etikaberbagi.jpg',
                'is_featured' => false,
                'status' => 'active',
            ],
            [
                'title' => 'Mengamankan Akun dari Hacker',
                'content' => 'Gunakan password kuat dan berbeda untuk setiap akun. Aktifkan autentikasi dua faktor jika tersedia. Jangan sembarangan klik link yang mencurigakan dan selalu perbarui perangkat lunak untuk keamanan maksimal.',
                'category' => 'Keamanan',
                'thumbnail' => 'thumb_keamanan.jpg',
                'is_featured' => true,
                'status' => 'active',
            ],
            [
                'title' => 'Batasan Privasi di Grup Chat',
                'content' => 'Dalam grup chat, jangan sembarangan membagikan informasi pribadi anggota lain. Hormati privasi mereka, dan jangan forward pesan tanpa izin. Ini bagian dari etika digital yang penting untuk dipahami.',
                'category' => 'Privasi',
                'thumbnail' => 'thumb_grupchat.jpg',
                'is_featured' => false,
                'status' => 'active',
            ],
        ];

        foreach ($articles as $data) {
            $author = $authors->random();

            Article::create([
                'title' => $data['title'],
                'slug' => Str::slug($data['title']) . '-' . rand(100, 999),
                'content' => $data['content'],
                'category' => $data['category'],
                'thumbnail' => $data['thumbnail'],
                'is_featured' => $data['is_featured'],
                'status' => $data['status'],
                'created_by' => $author->id,
                'created_at' => $faker->dateTimeBetween('-2 months', 'now'),
                'updated_at' => $faker->dateTimeBetween('-1 month', 'now'),
            ]);
        }

        $this->command->info('ArticleSeeder selesai: Artikel sudah siap dan relevan.');
    }
}
