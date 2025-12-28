<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumThread extends Model
{
    protected $fillable = [
        'user_id',
        'attachment',
        'title',
        'content',
        'is_anonymous',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(ForumComment::class, 'thread_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'thread_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

}
