<?php

namespace App\Actions\Dashboard;

use App\Models\Mapel;
use App\Models\Pengumuman;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\Peran;

class BuildAdminDashboard
{
    public function handle(): array
    {
        $tahunAktif = TahunAjaran::aktif();

        return [
            'totalSiswa' => Siswa::where('status', 'aktif')->count(),
            'siswaL' => Siswa::where('status', 'aktif')->where('jk', 'L')->count(),
            'siswaP' => Siswa::where('status', 'aktif')->where('jk', 'P')->count(),
            'guruKelas' => User::where('role', Peran::GURU_KELAS)->where('is_active', true)->count(),
            'guruMapel' => User::where('role', Peran::GURU_MAPEL)->where('is_active', true)->count(),
            'totalRombel' => Rombel::count(),
            'totalMapel' => Mapel::count(),
            'tahunAktif' => $tahunAktif,
            'semesterAktif' => $tahunAktif?->semester,
            'pengumuman' => Pengumuman::terbaru()->limit(5)->get(),
        ];
    }
}
