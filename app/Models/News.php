<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'title',
        'content',
        'user_id',
    ];

    /**
     * Relasi ke User (penulis berita)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Comment (komentar pada berita)
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
