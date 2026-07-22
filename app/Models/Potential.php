<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['judul', 'kategori', 'deskripsi', 'foto', 'ikon', 'is_active'])]
class Potential extends Model
{
}
