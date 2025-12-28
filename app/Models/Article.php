<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'thumbnail',
        'category',
        'created_by',
        'status',
        'is_featured',
        'attachment'
    ];

    // RELASI
    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
