<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $galleries = [
            [
                'judul' => 'Panen Raya Padi Organik',
                'deskripsi' => 'Suasana panen raya padi organik di area persawahan Dusun 1 yang dihadiri oleh Kepala Desa dan kelompok tani.',
                'gambar' => 'gallery/placeholder.jpg',
                'kategori' => 'kegiatan',
                'is_active' => true,
            ],
            [
                'judul' => 'Peresmian Jalan Usaha Tani',
                'deskripsi' => 'Acara peresmian jalan usaha tani sepanjang 2 km yang menghubungkan Dusun 1 dan Dusun 2.',
                'gambar' => 'gallery/placeholder.jpg',
                'kategori' => 'kegiatan',
                'is_active' => true,
            ],
            [
                'judul' => 'Keindahan Curug Cinta',
                'deskripsi' => 'Air terjun Curug Cinta yang menjadi destinasi wisata alam unggulan Desa Contoh.',
                'gambar' => 'gallery/placeholder.jpg',
                'kategori' => 'wisata',
                'is_active' => true,
            ],
            [
                'judul' => 'Pengajian Akbar Desa',
                'deskripsi' => 'Suasana pengajian akbar di Masjid Al-Muttaqin yang dihadiri ratusan jamaah dari dalam dan luar desa.',
                'gambar' => 'gallery/placeholder.jpg',
                'kategori' => 'kegiatan',
                'is_active' => true,
            ],
            [
                'judul' => 'Kerajinan Anyaman Bambu',
                'deskripsi' => 'Produk anyaman bambu buatan pengrajin Desa Contoh yang sudah menembus pasar ekspor.',
                'gambar' => 'gallery/placeholder.jpg',
                'kategori' => 'produk',
                'is_active' => true,
            ],
            [
                'judul' => 'Bazar UMKM Desa',
                'deskripsi' => 'Kegiatan bazar UMKM yang menampilkan berbagai produk unggulan masyarakat Desa Contoh.',
                'gambar' => 'gallery/placeholder.jpg',
                'kategori' => 'kegiatan',
                'is_active' => true,
            ],
            [
                'judul' => 'Senja di Persawahan',
                'deskripsi' => 'Pemandangan senja yang indah di area persawahan Desa Contoh dengan latar pegunungan.',
                'gambar' => 'gallery/placeholder.jpg',
                'kategori' => 'wisata',
                'is_active' => true,
            ],
            [
                'judul' => 'Gotong Royong Bersih Desa',
                'deskripsi' => 'Warga desa bergotong royong membersihkan lingkungan desa secara bersama-sama.',
                'gambar' => 'gallery/placeholder.jpg',
                'kategori' => 'kegiatan',
                'is_active' => true,
            ],
            [
                'judul' => 'Pelatihan Digital Marketing UMKM',
                'deskripsi' => 'Pelatihan pemasaran digital bagi pelaku UMKM Desa Contoh di Balai Desa.',
                'gambar' => 'gallery/placeholder.jpg',
                'kategori' => 'kegiatan',
                'is_active' => false,
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }
    }
}
