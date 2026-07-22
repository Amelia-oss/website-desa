<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['kategori', 'label', 'nilai', 'satuan', 'tahun'])]
class Statistic extends Model
{
}
