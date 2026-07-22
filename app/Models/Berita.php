<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['judul', 'slug', 'konten', 'gambar', 'penulis', 'is_published', 'published_at'])]
class Berita extends Model
{
    protected $table = 'news';
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }
}
