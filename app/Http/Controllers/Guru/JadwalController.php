<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Pengaturan;
use App\Models\Rombel;
use App\Support\Peran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $libur = Pengaturan::current()->hari_libur ?? 'minggu';
        $hariAktif = array_values(array_filter(Jadwal::HARI, fn ($hari) => $hari !== $libur && $hari !== 'minggu'));

        if ($user->role === Peran::GURU_MAPEL) {
            $mengajar = Jadwal::with(['mapel', 'rombel.tahunAjaran'])
                ->tahunAktif()->where('pengajar_user_id', $user->id)
                ->where('jenis', 'mapel')
                ->orderBy('jam_mulai')
                ->get()
                ->groupBy('hari');

            return view('guru.jadwal.mapel', [
                'hariAktif' => $hariAktif,
                'mengajar' => $mengajar,
            ]);
        }

        $rombels = Rombel::with('tahunAjaran')->tahunAktif()->where('wali_user_id', $user->id)->orderByDesc('id')->get();
        $rombel = $rombels->firstWhere('id', (int) $request->input('rombel_id')) ?? $rombels->first();

        $entri = collect();

        if ($rombel) {
            $entri = Jadwal::with(['mapel', 'pengajar'])
                ->where('rombel_id', $rombel->id)
                ->orderBy('jam_mulai')
                ->get()
                ->groupBy('hari');
        }

        return view('guru.jadwal.wali', [
            'rombels' => $rombels,
            'rombel' => $rombel,
            'hariAktif' => $hariAktif,
            'entri' => $entri,
        ]);
    }
}
