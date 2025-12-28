<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'thread_id',
        'comment_id',
        'reporter_id',
        'reason',
        'status'
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function thread()
    {
        return $this->belongsTo(ForumThread::class);
    }

    public function comment()
    {
        return $this->belongsTo(ForumComment::class);
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }
}
