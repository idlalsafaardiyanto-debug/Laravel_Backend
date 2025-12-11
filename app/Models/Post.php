<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'content', 'image_url'
    ];

    // Relasi: Berita dimiliki oleh satu User (Penulis)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Berita memiliki banyak Komentar
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}