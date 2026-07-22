<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VillageProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\VillageProfile::create([
            'nama_desa' => 'Desa Contoh',
            'alamat' => 'Jl. Utama No. 1, Desa Contoh',
            'kecamatan' => 'Kecamatan Contoh',
            'kabupaten' => 'Kabupaten Contoh',
            'provinsi' => 'Jawa Barat',
            'kode_pos' => '12345',
            'sejarah' => 'Desa Contoh merupakan desa yang berdiri sejak tahun 1900. Desa ini memiliki potensi yang besar di bidang pertanian dan pariwisata. Masyarakat desa hidup rukun dan gotong royong dalam membangun desa.',
            'visi' => 'Terwujudnya Desa Contoh yang Maju, Mandiri, dan Sejahtera',
            'misi' => '1. Meningkatkan kualitas pelayanan publik\n2. Mengembangkan potensi desa\n3. Meningkatkan partisipasi masyarakat dalam pembangunan',
            'telepon' => '(0265) 123456',
            'email' => 'desa@contoh.id',
            'whatsapp' => '6281212345678',
        ]);
    }
}
