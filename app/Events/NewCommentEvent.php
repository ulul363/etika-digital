<?php

namespace App\Events;

use App\Models\ForumComment;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewCommentEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public ForumComment $comment;

    public function __construct(ForumComment $comment)
    {
        // Load relasi biar aman dipakai di frontend
        $this->comment = $comment->load('user');
    }

    /**
     * Channel broadcast
     */
    public function broadcastOn(): Channel
    {
        return new Channel('thread.' . $this->comment->thread_id);
    }

    /**
     * Nama event di frontend
     */
    public function broadcastAs(): string
    {
        return 'new-comment';
    }

    /**
     * Data yang dikirim ke frontend
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->comment->id,
            'content' => $this->comment->content,
            'created_at' => $this->comment->created_at->format('d M Y H:i'),
            'is_anonymous' => $this->comment->is_anonymous,
            'user' => [
                'name' => $this->comment->is_anonymous
                    ? 'Anonymous'
                    : $this->comment->user->name,
            ],
        ];
    }
}
