<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ForumThreadSeeder::class,
            ForumCommentSeeder::class,
            ReportSeeder::class,
            ArticleSeeder::class,
            ChatifySeeder::class,
        ]);
    }
}
