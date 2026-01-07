<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ForumThread;
use App\Models\ForumComment;
use App\Models\Report;
use Faker\Factory as Faker;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Ambil user biasa (pelapor)
        $users = User::where('role', 'user')->get();

        // Ambil semua thread & komentar
        $threads = ForumThread::all();
        $comments = ForumComment::all();

        // Alasan laporan
        $reasons = [
            'Mengandung konten yang menyinggung',
            'Data pribadi dibagikan tanpa izin',
            'Komentar kasar atau menghina',
            'Informasi hoaks / tidak benar',
            'Spam atau promosi tidak relevan',
        ];

        // Buat laporan untuk thread
        foreach ($threads as $thread) {
            if ($faker->boolean(20)) { // 20% thread dilaporkan
                $reporter = $users->random();

                Report::create([
                    'thread_id' => $thread->id,
                    'comment_id' => null,
                    'reporter_id' => $reporter->id,
                    'reason' => $faker->randomElement($reasons),
                    'status' => $faker->randomElement(['pending', 'approved', 'rejected']),
                    'created_at' => $faker->dateTimeBetween($thread->created_at, 'now'),
                ]);

                // Jika report disetujui, bisa langsung lock thread
                if (rand(0, 1)) {
                    $thread->status = 'locked';
                    $thread->save();
                }
            }
        }

        // Buat laporan untuk komentar
        foreach ($comments as $comment) {
            if ($faker->boolean(15)) { // 15% komentar dilaporkan
                $reporter = $users->random();

                Report::create([
                    'thread_id' => $comment->thread_id,
                    'comment_id' => $comment->id,
                    'reporter_id' => $reporter->id,
                    'reason' => $faker->randomElement($reasons),
                    'status' => $faker->randomElement(['pending', 'approved', 'rejected']),
                    'created_at' => $faker->dateTimeBetween($comment->created_at, 'now'),
                ]);
            }
        }
    }
}
