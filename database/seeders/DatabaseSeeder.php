<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Desa',
            'email' => 'admin@desa.id',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        $this->call([
            VillageProfileSeeder::class,
            OfficialSeeder::class,
            StatisticSeeder::class,
            PotentialSeeder::class,
            AgendaSeeder::class,
            BeritaSeeder::class,
            GallerySeeder::class,
            ContactSeeder::class,
        ]);
    }
}
