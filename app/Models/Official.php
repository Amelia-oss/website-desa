<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['nama', 'jabatan', 'nip', 'foto', 'deskripsi', 'urutan'])]
class Official extends Model
{
}
