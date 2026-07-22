<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'nama_desa', 'alamat', 'kecamatan', 'kabupaten', 'provinsi', 'kode_pos',
    'sejarah', 'visi', 'misi', 'telepon', 'email', 'whatsapp', 'website',
    'logo', 'hero_image', 'map_embed'
])]
class VillageProfile extends Model
{
    protected $table = 'village_profiles';
}
