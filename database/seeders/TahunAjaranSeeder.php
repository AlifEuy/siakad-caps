<?php

namespace Database\Seeders;

use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        $ganjil = TahunAjaran::updateOrCreate(
            [
                'nama' => '2026/2027',
                'semester' => TahunAjaran::SEMESTER_GANJIL,
            ],
            [
                'tanggal_mulai' => '2026-07-13',
                'tanggal_selesai' => '2026-12-31',
                'kunci_nilai' => '2027-01-10',
            ]
        );

        TahunAjaran::updateOrCreate(
            [
                'nama' => '2026/2027',
                'semester' => TahunAjaran::SEMESTER_GENAP,
            ],
            [
                'tanggal_mulai' => '2027-01-04',
                'tanggal_selesai' => '2027-06-30',
                'kunci_nilai' => null,
            ]
        );

        if (TahunAjaran::aktif() === null) {
            $ganjil->update(['aktif' => true]);
        }
    }
}
