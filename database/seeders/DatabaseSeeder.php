<?php

namespace Database\Seeders;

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
        $this->call([
            AdminSeeder::class,
            MapelSeeder::class,
            PengaturanSeeder::class,
            TahunAjaranSeeder::class,
            GuruSeeder::class,
            RombelSeeder::class,
            SiswaSeeder::class,
            JadwalSeeder::class,
            KurikulumSeeder::class,
            P5Seeder::class,
            EkskulSeeder::class,
            NilaiSeeder::class,
            CatatanWaliSeeder::class,
            PengumumanSeeder::class,
            HariLiburSeeder::class,
        ]);
    }
}
