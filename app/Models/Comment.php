<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'content',
        'user_id',
        'news_id',
    ];


    /**
     * Relasi ke User (penulis komentar)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke News (berita yang dikomentari)
     */
    public function news()
    {
        return $this->belongsTo(News::class);
    }
}
