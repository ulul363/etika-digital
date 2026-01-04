<?php

namespace App\Services;

use App\Models\ForumThread;

class ForumThreadService
{
    public function create(array $data, int $userId): ForumThread
    {
        return ForumThread::create([
            'title' => $data['title'],
            'content' => $data['content'],
            'user_id' => $userId,
            'is_anonymous' => $data['is_anonymous'] ?? false,
            'status' => 'active',
        ]);
    }
}
