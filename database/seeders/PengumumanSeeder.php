<?php

namespace Database\Seeders;

use App\Models\Pengumuman;
use Illuminate\Database\Seeder;

class PengumumanSeeder extends Seeder
{
    public function run(): void
    {
        $pengumuman = [
            [
                'judul' => 'Selamat Datang Tahun Ajaran 2026/2027',
                'isi' => 'Selamat datang kembali seluruh siswa, guru, dan orang tua. Mari awali tahun ajaran baru dengan semangat belajar dan bekerja sama.',
                'target' => Pengumuman::SEMUA,
                'tayang_at' => '2026-07-13 07:00:00',
                'pin' => true,
            ],
            [
                'judul' => 'Persiapan Penilaian Sumatif Akhir Semester',
                'isi' => 'Bapak/Ibu guru dimohon melengkapi nilai sumatif dan deskripsi capaian pembelajaran sebelum batas pengisian rapor.',
                'target' => Pengumuman::GURU,
                'tayang_at' => '2026-11-20 08:00:00',
                'pin' => false,
            ],
            [
                'judul' => 'Jadwal Pembagian Rapor Semester Ganjil',
                'isi' => 'Rapor semester ganjil dapat diunduh melalui portal orang tua mulai tanggal 19 Desember 2026. Silakan hubungi wali kelas bila ada kendala.',
                'target' => Pengumuman::ORANG_TUA,
                'tayang_at' => '2026-12-18 10:00:00',
                'pin' => false,
            ],
            [
                'judul' => 'Kegiatan P5 dan Ekstrakurikuler Semester Ganjil',
                'isi' => 'Kegiatan projek penguatan profil pelajar Pancasila dan ekstrakurikuler berlangsung sesuai jadwal. Orang tua dapat mendampingi anak di rumah.',
                'target' => Pengumuman::SEMUA,
                'tayang_at' => '2026-09-01 09:00:00',
                'pin' => false,
            ],
        ];

        foreach ($pengumuman as $row) {
            Pengumuman::updateOrCreate(
                ['judul' => $row['judul']],
                [
                    'isi' => $row['isi'],
                    'target' => $row['target'],
                    'tayang_at' => $row['tayang_at'],
                    'pin' => $row['pin'],
                ]
            );
        }
    }
}
