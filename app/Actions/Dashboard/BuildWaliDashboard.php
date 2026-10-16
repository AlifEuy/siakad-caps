<?php

namespace App\Actions\Dashboard;

use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Pengumuman;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Support\Carbon;

class BuildWaliDashboard
{
    public function handle(User $wali): array
    {
        $hariIni = Carbon::today();
        $namaHari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'][$hariIni->dayOfWeekIso - 1];

        $rombel = Rombel::with('tahunAjaran')
            ->where('wali_user_id', $wali->id)
            ->orderByDesc('id')
            ->first();

        $jadwalHariIni = $rombel
            ? Jadwal::with(['mapel', 'pengajar'])
                ->where('rombel_id', $rombel->id)
                ->where('hari', $namaHari)
                ->orderBy('jam_mulai')
                ->get()
            : collect();

        $absensiTerisi = $rombel
            ? Absensi::where('rombel_id', $rombel->id)->whereDate('tanggal', $hariIni)->count()
            : 0;

        return [
            'rombel' => $rombel,
            'jumlahSiswa' => $rombel ? Siswa::where('rombel_id', $rombel->id)->aktif()->count() : 0,
            'jadwalHariIni' => $jadwalHariIni,
            'absensiTerisi' => $absensiTerisi,
            'namaHari' => $namaHari,
            'tahunAktif' => TahunAjaran::aktif(),
            'pengumuman' => Pengumuman::tayang()->untukPeran($wali->role)->terbaru()->limit(5)->get(),
        ];
    }
}
