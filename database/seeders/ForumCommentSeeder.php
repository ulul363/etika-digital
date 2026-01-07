<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ForumThread;
use App\Models\ForumComment;
use Faker\Factory as Faker;

class ForumCommentSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $users = User::whereIn('role', ['user', 'konsultan'])->get();

        // Hanya thread yang masih aktif
        $threads = ForumThread::where('status', 'active')->get();

        // Template komentar sesuai topik etika digital
        $commentsPool = [
            'Saya pikir selalu penting untuk menjaga privasi data pribadi.',
            'Jangan membagikan foto teman tanpa izin mereka.',
            'Jika mendapat komentar kasar, lebih baik abaikan dan laporkan.',
            'Selalu cek fakta sebelum membagikan informasi di internet.',
            'Gunakan password yang kuat dan jangan bagikan ke orang lain.',
            'Hati-hati dengan spam dan phishing di grup WhatsApp.',
            'Cyberbullying harus dilaporkan ke platform atau admin.',
            'Menjaga etika digital itu tanggung jawab semua pengguna.',
            'Screenshot percakapan orang lain sebaiknya dengan izin.',
            'Privasi anggota grup harus dihormati, jangan sembarangan share info.',
        ];

        foreach ($threads as $thread) {
            $commentCount = rand(3, 8);
            $comments = collect();

            for ($i = 0; $i < $commentCount; $i++) {
                $comment = ForumComment::create([
                    'thread_id' => $thread->id,
                    'user_id' => $users->random()->id,
                    'content' => $faker->randomElement($commentsPool),
                    'is_anonymous' => $faker->boolean(30),
                    'created_at' => $faker->dateTimeBetween($thread->created_at, 'now'),
                ]);

                $comments->push($comment);
            }

            // Buat balasan (reply)
            foreach ($comments as $parentComment) {
                if ($faker->boolean(50)) {
                    $replyCount = rand(1, 3);
                    for ($r = 0; $r < $replyCount; $r++) {
                        ForumComment::create([
                            'thread_id' => $thread->id,
                            'user_id' => $users->random()->id,
                            'parent_id' => $parentComment->id,
                            'content' => $faker->randomElement($commentsPool),
                            'is_anonymous' => $faker->boolean(20),
                            'created_at' => $faker->dateTimeBetween(
                                $parentComment->created_at,
                                'now'
                            ),
                        ]);
                    }
                }
            }
        }
    }
}
