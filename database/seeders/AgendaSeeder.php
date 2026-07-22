<?php

namespace Database\Seeders;

use App\Models\Agenda;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AgendaSeeder extends Seeder
{
    public function run(): void
    {
        $agendas = [
            [
                'judul' => 'Gotong Royong Bersih Desa',
                'tanggal' => Carbon::now()->addDays(7)->toDateString(),
                'waktu' => '07:00',
                'lokasi' => 'Seluruh Wilayah Desa',
                'deskripsi' => 'Kegiatan gotong royong membersihkan desa secara serentak. Diharapkan partisipasi seluruh warga desa. Membawa peralatan kebersihan masing-masing.',
                'status' => 'akan_datang',
            ],
            [
                'judul' => 'Musyawarah Rencana Pembangunan Desa',
                'tanggal' => Carbon::now()->addDays(14)->toDateString(),
                'waktu' => '09:00',
                'lokasi' => 'Aula Kantor Desa',
                'deskripsi' => 'Musyawarah perencanaan pembangunan desa untuk tahun anggaran mendatang. Diikuti oleh perangkat desa, BPD, dan perwakilan masyarakat.',
                'status' => 'akan_datang',
            ],
            [
                'judul' => 'Pelatihan UMKM Digital Marketing',
                'tanggal' => Carbon::now()->addDays(21)->toDateString(),
                'waktu' => '08:30',
                'lokasi' => 'Balai Desa',
                'deskripsi' => 'Pelatihan pemasaran digital bagi pelaku UMKM desa. Materi meliputi fotografi produk, pembuatan konten media sosial, dan penggunaan marketplace.',
                'status' => 'akan_datang',
            ],
            [
                'judul' => 'Posyandu Balita Bulanan',
                'tanggal' => Carbon::now()->subDays(3)->toDateString(),
                'waktu' => '08:00',
                'lokasi' => 'Posyandu Mawar Merah',
                'deskripsi' => 'Pelayanan posyandu rutin untuk balita. Meliputi penimbangan, imunisasi, dan penyuluhan gizi.',
                'status' => 'selesai',
            ],
            [
                'judul' => 'Peringatan HUT RI Ke-81',
                'tanggal' => '2026-08-17',
                'waktu' => '07:00',
                'lokasi' => 'Lapangan Desa',
                'deskripsi' => 'Upacara peringatan kemerdekaan RI dilanjutkan dengan berbagai perlombaan tradisional untuk warga desa.',
                'status' => 'akan_datang',
            ],
            [
                'judul' => 'Rapat Koordinasi Perangkat Desa',
                'tanggal' => Carbon::now()->toDateString(),
                'waktu' => '10:00',
                'lokasi' => 'Kantor Desa',
                'deskripsi' => 'Rapat koordinasi rutin perangkat desa membahas evaluasi program kerja dan persiapan kegiatan Mendatang.',
                'status' => 'berlangsung',
            ],
            [
                'judul' => 'Bazar UMKM Desa Sejahtera',
                'tanggal' => Carbon::now()->subDays(14)->toDateString(),
                'waktu' => '08:00',
                'lokasi' => 'Halaman Kantor Desa',
                'deskripsi' => 'Bazar produk UMKM desa dengan berbagai macam produk unggulan seperti makanan ringan, kerajinan, dan hasil pertanian organik.',
                'status' => 'selesai',
            ],
            [
                'judul' => 'Pengajian Akbar dan Santunan Anak Yatim',
                'tanggal' => Carbon::now()->subDays(30)->toDateString(),
                'waktu' => '09:00',
                'lokasi' => 'Masjid Al-Muttaqin',
                'deskripsi' => 'Pengajian akbar dalam rangka memperingati bulan suci. Dilanjutkan dengan santunan kepada 50 anak yatim di desa.',
                'status' => 'selesai',
            ],
        ];

        foreach ($agendas as $agenda) {
            Agenda::create($agenda);
        }
    }
}
