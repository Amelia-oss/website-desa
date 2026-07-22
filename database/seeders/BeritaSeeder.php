<?php

namespace Database\Seeders;

use App\Models\Berita;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $beritas = [
            [
                'judul' => 'Kepala Desa Resmikan Jalan Usaha Tani Sepanjang 2 Km',
                'slug' => 'kepala-desa-resmikan-jalan-usaha-tani',
                'konten' => 'Desa Contoh kembali menunjukkan komitmennya dalam mendukung sektor pertanian. Kepala Desa H. Ahmad Supriyadi, S.Pd. meresmikan jalan usaha tani sepanjang 2 kilometer yang menghubungkan area persawahan Dusun 1 dan Dusun 2. Pembangunan jalan ini menggunakan anggaran Dana Desa tahun 2026 senilai Rp 450 juta. Jalan ini diharapkan dapat mempermudah akses petani dalam mengangkut hasil panen dan pupuk ke lahan pertanian. \n\n"Alhamdulillah, dengan selesainya jalan ini, para petani tidak perlu lagi kesulitan membawa hasil panen melewati pematang sawah. Truk kecil sudah bisa masuk ke area persawahan," ujar Kepala Desa dalam sambutannya. Acara peresmian dihadiri oleh perangkat desa, BPD, dan kelompok tani setempat. Masyarakat menyambut positif pembangunan infrastruktur ini dan berharap dapat meningkatkan produktivitas pertanian desa.',
                'penulis' => 'Admin Desa',
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(2),
            ],
            [
                'judul' => 'Desa Contoh Raih Juara 1 Lomba Desa Tingkat Kabupaten',
                'slug' => 'desa-contoh-raih-juara-1-lomba-desa',
                'konten' => 'Prestasi membanggakan kembali diraih oleh Desa Contoh. Dalam ajang Lomba Desa Tingkat Kabupaten tahun 2026, Desa Contoh berhasil meraih Juara 1 dan berhak mewakili kabupaten ke tingkat provinsi. Penilaian meliputi aspek pemerintahan, kewilayahan, kemasyarakatan, dan inovasi desa. \n\n"Ini adalah hasil kerja keras seluruh masyarakat Desa Contoh. Kami tidak akan berpuas diri dan akan terus berbenah untuk menghadapi lomba di tingkat provinsi," ungkap Kepala Desa. Beberapa program unggulan Desa Contoh yang menjadi nilai plus antara lain pengelolaan BUMDes yang sukses, program bank sampah, dan digitalisasi pelayanan desa. Piala dan piagam penghargaan diterima langsung oleh Kepala Desa di Pendopo Kabupaten pada hari Senin, 20 Juli 2026.',
                'penulis' => 'Admin Desa',
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(5),
            ],
            [
                'judul' => 'BUMDes "Maju Bersama" Bagikan Dividen kepada Masyarakat',
                'slug' => 'bumdes-maju-bersama-bagikan-dividen',
                'konten' => 'Badan Usaha Milik Desa (BUMDes) "Maju Bersama" menggelar Rapat Anggota Tahunan (RAT) dan membagikan dividen kepada masyarakat Desa Contoh. Total dividen yang dibagikan mencapai Rp 75 juta dari laba bersih tahun 2025 sebesar Rp 250 juta. \n\nBUMDes Maju Bersama mengelola beberapa unit usaha antara lain: usaha simpan pinjam, pengelolaan air bersih, penyewaan alat pertanian, dan toko sembako. "Kami bersyukur BUMDes terus berkembang dan bisa memberikan manfaat nyata bagi masyarakat. Dividen ini adalah bukti bahwa Badan Usaha Milik Desa bisa menjadi pilar ekonomi desa," jelas Direktur BUMDes, Bambang Setiawan. Pembagian dividen dilakukan secara proporsional berdasarkan penyertaan modal warga.',
                'penulis' => 'Admin Desa',
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(10),
            ],
            [
                'judul' => 'Posyandu Desa Contoh Gelar Imunisasi Campak Rubella',
                'slug' => 'posyandu-gelar-imunisasi-campak-rubella',
                'konten' => 'Posyandu Desa Contoh bekerja sama dengan Puskesmas Kecamatan menggelar imunisasi Campak Rubella (MR) bagi balita. Kegiatan dilaksanakan di Posyandu Mawar Merah dan diikuti oleh 85 balita dari seluruh dusun. \n\n"Imunisasi ini sangat penting untuk melindungi anak-anak dari penyakit campak dan rubella yang bisa menyebabkan komplikasi serius," ujar bidan desa, Yuli Rahmawati. Selain imunisasi, kegiatan juga diisi dengan penyuluhan tentang gizi seimbang dan pemberian vitamin A. Para orang tua sangat antusias mengikuti kegiatan ini. Posyandu Desa Contoh rutin melaksanakan pelayanan setiap bulan pada minggu kedua.',
                'penulis' => 'Admin Desa',
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(15),
            ],
            [
                'judul' => 'Kelompok Tani "Tani Makmur" Panen Raya Padi Organik',
                'slug' => 'kelompok-tani-tani-makmur-panen-raya',
                'konten' => 'Kelompok Tani "Tani Makmur" Desa Contoh menggelar panen raya padi organik di lahan sawah seluas 25 hektar. Panen raya ini menghasilkan gabah kering panen sebanyak 112,5 ton atau setara 4,5 ton per hektar. \n\n"Meskipun menggunakan metode organik, hasil panen kami tidak kalah dengan yang menggunakan pupuk kimia. Malahan, harga jual beras organik kami lebih tinggi," kata ketua kelompok tani, Pak Engkos. Beras organik produksi kelompok tani ini dipasarkan dengan merek "Beras Sehat Desa Kita" yang telah memiliki izin edar BPOM. Pemerintah desa berencana memperluas lahan pertanian organik menjadi 50 hektar pada tahun depan.',
                'penulis' => 'Admin Desa',
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(20),
            ],
            [
                'judul' => 'Pelatihan Pembuatan Pupuk Organik bagi Warga Desa',
                'slug' => 'pelatihan-pembuatan-pupuk-organik',
                'konten' => 'Pemerintah Desa Contoh menyelenggarakan pelatihan pembuatan pupuk organik bagi warga desa. Pelatihan ini diadakan di Balai Desa dan diikuti oleh 40 peserta dari berbagai kelompok tani. \n\nMateri pelatihan meliputi pembuatan kompos, pupuk cair organik (POC), dan bioaktivator. Narasumber berasal dari Dinas Pertanian Kabupaten. "Dengan membuat pupuk organik sendiri, petani bisa menghemat biaya produksi hingga 40% dan hasil panen lebih sehat," jelas narasumber. Pemerintah desa juga memberikan bantuan peralatan pembuatan pupuk organik kepada kelompok tani. Pelatihan serupa direncanakan akan diadakan secara berkala setiap tiga bulan.',
                'penulis' => 'Admin Desa',
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(30),
            ],
            [
                'judul' => 'Pemuda Desa Contoh Juara Turnamen Futsal Antar Desa',
                'slug' => 'pemuda-juara-turnamen-futsal-antar-desa',
                'konten' => 'Tim futsal pemuda Desa Contoh berhasil meraih juara 1 dalam Turnamen Futsal Antar Desa se-Kecamatan Contoh yang diselenggarakan dalam rangka memperingati Hari Kemerdekaan. Final yang berlangsung sengit melawan tim dari Desa Tetangga berakhir dengan skor 3-2. \n\n"Kami sangat bangga dengan prestasi pemuda-pemudi desa. Ini menunjukkan bahwa generasi muda Desa Contoh memiliki bakat dan semangat yang luar biasa," ujar Kepala Desa. Turnamen ini diikuti oleh 12 desa se-Kecamatan Contoh. Sebagai juara, tim Desa Contoh membawa pulang tropi dan hadiah uang pembinaan sebesar Rp 5 juta. Kegiatan olahraga rutin di desa terus didorong untuk membina bakat pemuda.',
                'penulis' => 'Admin Desa',
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(40),
            ],
            [
                'judul' => 'Program Sanitasi: 100 Rumah Terima Bantuan Jamban Sehat',
                'slug' => 'program-sanitasi-bantuan-jamban-sehat',
                'konten' => 'Pemerintah Desa Contoh melalui program Sanitasi Berbasis Masyarakat (Sanimas) menyalurkan bantuan pembangunan jamban sehat kepada 100 rumah tangga. Program ini bertujuan untuk mengakhiri praktik Buang Air Besar Sembarangan (BABS) di desa. \n\nSetiap rumah penerima bantuan mendapatkan bantuan material sebesar Rp 2,5 juta untuk pembangunan jamban sehat lengkap dengan septic tank. "Kami targetkan di akhir tahun ini, Desa Contoh sudah 100% ODF (Open Defecation Free)," tegas Kepala Desa. Program ini disambut antusias warga. Selain bantuan jamban, desa juga membangun Instalasi Pengolahan Air Limbah (IPAL) komunal di dua titik padat penduduk.',
                'penulis' => 'Admin Desa',
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($beritas as $berita) {
            Berita::create($berita);
        }
    }
}
