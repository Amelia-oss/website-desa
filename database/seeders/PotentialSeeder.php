<?php

namespace Database\Seeders;

use App\Models\Potential;
use Illuminate\Database\Seeder;

class PotentialSeeder extends Seeder
{
    public function run(): void
    {
        $potentials = [
            [
                'judul' => 'Wisata Alam Curug Cinta',
                'kategori' => 'wisata',
                'deskripsi' => 'Air terjun setinggi 25 meter yang terletak di Dusun 2. Dikelilingi hutan hijau yang asri, cocok untuk wisata alam dan fotografi. Akses jalan sudah diperbaiki dan tersedia area parkir yang luas.',
                'ikon' => 'tree-pine',
                'is_active' => true,
            ],
            [
                'judul' => 'Sentra Kerajinan Anyaman Bambu',
                'kategori' => 'ekonomi',
                'deskripsi' => 'Produksi anyaman bambu seperti besek, tampah, dan perabot rumah tangga. Sudah menembus pasar ekspor ke Jepang dan Korea. Memberdayakan lebih dari 50 pengrajin lokal.',
                'ikon' => 'basket',
                'is_active' => true,
            ],
            [
                'judul' => 'Pertanian Padi Organik',
                'kategori' => 'pertanian',
                'deskripsi' => 'Lahan sawah organik seluas 50 hektar yang telah bersertifikat organik. Produksi beras organik \"Beras Sehat Desa Kita\" telah dipasarkan di supermarket kota kabupaten.',
                'ikon' => 'wheat',
                'is_active' => true,
            ],
            [
                'judul' => 'Budidaya Ikan Air Tawar',
                'kategori' => 'perikanan',
                'deskripsi' => 'Kelompok tani ikan \"Mina Jaya\" mengelola 30 kolam budidaya ikan nila, lele, dan gurame. Produksi mencapai 5 ton per bulan dan dipasok ke berbagai rumah makan di wilayah kabupaten.',
                'ikon' => 'fish',
                'is_active' => true,
            ],
            [
                'judul' => 'Kampung Wisata Edukasi Batik',
                'kategori' => 'wisata',
                'deskripsi' => 'Kampung batik dengan motif khas desa yang terinspirasi dari alam sekitar. Pengunjung dapat belajar membatik langsung dari pengrajin. Terdapat pula galeri dan toko oleh-oleh batik.',
                'ikon' => 'palette',
                'is_active' => true,
            ],
            [
                'judul' => 'Peternakan Sapi Potong',
                'kategori' => 'peternakan',
                'deskripsi' => 'Kelompok ternak \"Murni Jaya\" mengelola 150 ekor sapi potong dengan sistem kandang kelompok. Program penggemukan sapi berhasil meningkatkan ekonomi anggota kelompok.',
                'ikon' => 'cow',
                'is_active' => true,
            ],
            [
                'judul' => 'Pengolahan Kopi Arabika',
                'kategori' => 'perkebunan',
                'deskripsi' => 'Kebun kopi arabika seluas 15 hektar di lereng bukit bagian utara. Diolah dengan metode full wash dan natural process. Sudah memiliki brand \"Kopi Arum Desa\" dengan rasa khas.',
                'ikon' => 'coffee',
                'is_active' => false,
            ],
        ];

        foreach ($potentials as $potential) {
            Potential::create($potential);
        }
    }
}
