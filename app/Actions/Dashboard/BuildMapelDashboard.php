<?php

namespace App\Actions\Dashboard;

use App\Models\Jadwal;
use App\Models\Pengumuman;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Support\Carbon;

class BuildMapelDashboard
{
    public function handle(User $guru): array
    {
        $hariIni = Carbon::today();
        $namaHari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'][$hariIni->dayOfWeekIso - 1];

        $mengajarHariIni = Jadwal::with(['mapel', 'rombel.tahunAjaran'])
            ->where('pengajar_user_id', $guru->id)
            ->where('hari', $namaHari)
            ->orderBy('jam_mulai')
            ->get();

        return [
            'mengajarHariIni' => $mengajarHariIni,
            'namaHari' => $namaHari,
            'tahunAktif' => TahunAjaran::aktif(),
            'pengumuman' => Pengumuman::tayang()->untukPeran($guru->role)->terbaru()->limit(5)->get(),
        ];
    }
}
