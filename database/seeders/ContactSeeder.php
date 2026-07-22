<?php

namespace Database\Seeders;

use App\Models\Contact;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            [
                'nama' => 'Budi Santoso',
                'email' => 'budi@email.com',
                'telepon' => '081234567890',
                'pesan' => 'Selamat siang, saya ingin menanyakan prosedur pembuatan KTP dan KK. Apa saja syarat-syarat yang diperlukan? Terima kasih.',
                'dibaca' => true,
                'dibaca_at' => Carbon::now()->subDays(1),
                'created_at' => Carbon::now()->subDays(2),
            ],
            [
                'nama' => 'Siti Rahmawati',
                'email' => 'siti@email.com',
                'telepon' => '082345678901',
                'pesan' => 'Mohon informasi mengenai jadwal posyandu balita bulan ini. Apakah ada perubahan jadwal? Terima kasih.',
                'dibaca' => true,
                'dibaca_at' => Carbon::now()->subHours(5),
                'created_at' => Carbon::now()->subDays(1),
            ],
            [
                'nama' => 'Asep Nugraha',
                'email' => 'asep@email.com',
                'telepon' => null,
                'pesan' => 'Saya ingin mendaftar sebagai anggota kelompok tani Tani Makmur. Saya memiliki lahan sawah seluas 1 hektar di Dusun 2. Mohon informasinya.',
                'dibaca' => false,
                'dibaca_at' => null,
                'created_at' => Carbon::now()->subHours(3),
            ],
            [
                'nama' => 'Dewi Anggraeni',
                'email' => 'dewi@email.com',
                'telepon' => '083456789012',
                'pesan' => 'Selamat sore, saya ingin melaporkan lampu penerangan jalan di RT 02 RW 01 mati sudah 3 hari. Mohon segera ditindaklanjuti karena membahayakan pengguna jalan.',
                'dibaca' => false,
                'dibaca_at' => null,
                'created_at' => Carbon::now()->subHours(1),
            ],
            [
                'nama' => 'Hendra Gunawan',
                'email' => 'hendra@email.com',
                'telepon' => '084567890123',
                'pesan' => 'Permohonan surat keterangan tidak mampu untuk keperluan pendaftaran beasiswa anak saya. Mohon informasi prosedur dan biaya pembuatannya.',
                'dibaca' => false,
                'dibaca_at' => null,
                'created_at' => Carbon::now()->subMinutes(30),
            ],
        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }
    }
}
