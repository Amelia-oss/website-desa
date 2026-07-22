<?php

namespace Database\Seeders;

use App\Models\Official;
use Illuminate\Database\Seeder;

class OfficialSeeder extends Seeder
{
    public function run(): void
    {
        $officials = [
            ['nama' => 'H. Ahmad Supriyadi, S.Pd.', 'jabatan' => 'Kepala Desa', 'nip' => '196501011990011001', 'urutan' => 1],
            ['nama' => 'Dewi Sartika, S.E.', 'jabatan' => 'Sekretaris Desa', 'nip' => '197503152005012002', 'urutan' => 2],
            ['nama' => 'Bambang Setiawan, S.E.', 'jabatan' => 'Bendahara Desa', 'nip' => '198002102006011003', 'urutan' => 3],
            ['nama' => 'Drs. H. Dede Kusnadi', 'jabatan' => 'Kasi Pemerintahan', 'nip' => '197812202007011004', 'urutan' => 4],
            ['nama' => 'Yuli Rahmawati, A.Md.', 'jabatan' => 'Kasi Kesejahteraan', 'nip' => '198503252008012005', 'urutan' => 5],
            ['nama' => 'Asep Kurniawan', 'jabatan' => 'Kasi Pelayanan Umum', 'nip' => '199001152009021006', 'urutan' => 6],
            ['nama' => 'Agus Salim', 'jabatan' => 'Kepala Dusun 1', 'nip' => '197106202007011007', 'urutan' => 7],
            ['nama' => 'Siti Nurjanah', 'jabatan' => 'Kepala Dusun 2', 'nip' => '197508122010012008', 'urutan' => 8],
            ['nama' => 'Engkos Kosasih', 'jabatan' => 'Ketua BPD', 'nip' => null, 'urutan' => 9],
            ['nama' => 'Hj. Ani Mulyani', 'jabatan' => 'Ketua PKK', 'nip' => null, 'urutan' => 10],
        ];

        foreach ($officials as $official) {
            Official::create($official);
        }
    }
}
