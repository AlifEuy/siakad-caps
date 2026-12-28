<?php

namespace Database\Seeders;

use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;

class RombelSeeder extends Seeder
{
    public function run(): void
    {
        $tahun = TahunAjaran::where('nama', '2026/2027')
            ->where('semester', TahunAjaran::SEMESTER_GANJIL)
            ->firstOrFail();

        for ($tingkat = 1; $tingkat <= 6; $tingkat++) {
            $wali = User::where('username', "guru.kelas{$tingkat}")->firstOrFail();

            Rombel::updateOrCreate(
                [
                    'tahun_ajaran_id' => $tahun->id,
                    'tingkat' => $tingkat,
                    'nama' => (string) $tingkat,
                ],
                [
                    'wali_user_id' => $wali->id,
                    'kapasitas' => 28,
                ]
            );
        }
    }
}
