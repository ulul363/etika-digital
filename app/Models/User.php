<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',  // Disarankan menggunakan is_active, jika status adalah aktif/non-aktif
    ];

    // Helper untuk role
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    public function isKonsultan()
    {
        return $this->role === 'konsultan';
    }

    public function getAnonymousId()
    {
        return 'User-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }

    public function getChatifyRoleAttribute()
    {
        return $this->role;
    }

    public function consultations()
    {
        return $this->hasMany(\App\Models\Consultation::class);
    }

    public function forumThreads()
    {
        return $this->hasMany(ForumThread::class);
    }

    // Opsional: jika pakai kontak di Chatify
    public function contacts()
    {
        return $this->hasManyThrough(
            \App\Models\User::class,
            \App\Models\ChMessage::class,
            'from_id',
            'id',
            'id',
            'to_id'
        );
    }
}
