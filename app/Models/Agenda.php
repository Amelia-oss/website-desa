<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['judul', 'tanggal', 'waktu', 'lokasi', 'deskripsi', 'status'])]
class Agenda extends Model
{
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'waktu' => 'datetime:H:i',
        ];
    }
}
