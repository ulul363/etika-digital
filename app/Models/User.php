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
        'status',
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

}
