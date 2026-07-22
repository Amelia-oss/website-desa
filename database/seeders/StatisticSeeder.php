<?php

namespace Database\Seeders;

use App\Models\Statistic;
use Illuminate\Database\Seeder;

class StatisticSeeder extends Seeder
{
    public function run(): void
    {
        $statistics = [
            // Kependudukan
            ['kategori' => 'kependudukan', 'label' => 'Jumlah Penduduk', 'nilai' => 3852, 'satuan' => 'Jiwa', 'tahun' => 2026],
            ['kategori' => 'kependudukan', 'label' => 'Laki-laki', 'nilai' => 1940, 'satuan' => 'Jiwa', 'tahun' => 2026],
            ['kategori' => 'kependudukan', 'label' => 'Perempuan', 'nilai' => 1912, 'satuan' => 'Jiwa', 'tahun' => 2026],
            ['kategori' => 'kependudukan', 'label' => 'Kepala Keluarga', 'nilai' => 985, 'satuan' => 'KK', 'tahun' => 2026],

            // Pendidikan
            ['kategori' => 'pendidikan', 'label' => 'SD/Sederajat', 'nilai' => 1100, 'satuan' => 'Orang', 'tahun' => 2026],
            ['kategori' => 'pendidikan', 'label' => 'SMP/Sederajat', 'nilai' => 650, 'satuan' => 'Orang', 'tahun' => 2026],
            ['kategori' => 'pendidikan', 'label' => 'SMA/Sederajat', 'nilai' => 780, 'satuan' => 'Orang', 'tahun' => 2026],
            ['kategori' => 'pendidikan', 'label' => 'Diploma/S1', 'nilai' => 320, 'satuan' => 'Orang', 'tahun' => 2026],
            ['kategori' => 'pendidikan', 'label' => 'Tidak Sekolah', 'nilai' => 150, 'satuan' => 'Orang', 'tahun' => 2026],

            // Pekerjaan
            ['kategori' => 'pekerjaan', 'label' => 'Petani', 'nilai' => 560, 'satuan' => 'Orang', 'tahun' => 2026],
            ['kategori' => 'pekerjaan', 'label' => 'Buruh Tani', 'nilai' => 340, 'satuan' => 'Orang', 'tahun' => 2026],
            ['kategori' => 'pekerjaan', 'label' => 'PNS/TNI/Polri', 'nilai' => 45, 'satuan' => 'Orang', 'tahun' => 2026],
            ['kategori' => 'pekerjaan', 'label' => 'Karyawan Swasta', 'nilai' => 280, 'satuan' => 'Orang', 'tahun' => 2026],
            ['kategori' => 'pekerjaan', 'label' => 'Wiraswasta', 'nilai' => 195, 'satuan' => 'Orang', 'tahun' => 2026],

            // Keagamaan
            ['kategori' => 'keagamaan', 'label' => 'Islam', 'nilai' => 3720, 'satuan' => 'Orang', 'tahun' => 2026],
            ['kategori' => 'keagamaan', 'label' => 'Kristen', 'nilai' => 85, 'satuan' => 'Orang', 'tahun' => 2026],
            ['kategori' => 'keagamaan', 'label' => 'Katolik', 'nilai' => 32, 'satuan' => 'Orang', 'tahun' => 2026],
            ['kategori' => 'keagamaan', 'label' => 'Hindu', 'nilai' => 10, 'satuan' => 'Orang', 'tahun' => 2026],
            ['kategori' => 'keagamaan', 'label' => 'Budha', 'nilai' => 5, 'satuan' => 'Orang', 'tahun' => 2026],

            // Sarana prasarana
            ['kategori' => 'sarana', 'label' => 'Masjid', 'nilai' => 3, 'satuan' => 'Unit', 'tahun' => 2026],
            ['kategori' => 'sarana', 'label' => 'Mushola', 'nilai' => 7, 'satuan' => 'Unit', 'tahun' => 2026],
            ['kategori' => 'sarana', 'label' => 'Sekolah SD', 'nilai' => 2, 'satuan' => 'Unit', 'tahun' => 2026],
            ['kategori' => 'sarana', 'label' => 'Sekolah SMP', 'nilai' => 1, 'satuan' => 'Unit', 'tahun' => 2026],
            ['kategori' => 'sarana', 'label' => 'Posyandu', 'nilai' => 4, 'satuan' => 'Unit', 'tahun' => 2026],
        ];

        foreach ($statistics as $statistic) {
            Statistic::create($statistic);
        }
    }
}
