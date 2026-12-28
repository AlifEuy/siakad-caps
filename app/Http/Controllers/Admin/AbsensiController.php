<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\AbsensiDasar;
use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\AbsensiLog;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    use AbsensiDasar;

    public function index(Request $request): View
    {
        $tanggal = $request->input('tanggal') ? Carbon::parse($request->input('tanggal')) : Carbon::today();
        $bolehPilih = ! $tanggal->gt(Carbon::today()) && ! $this->libur($tanggal);

        $rombels = Rombel::with(['tahunAjaran', 'wali'])->tahunAktif()->orderBy('tingkat')->orderBy('nama')->get();

        $hitungan = Absensi::whereDate('tanggal', $tanggal)
            ->selectRaw('rombel_id, status, COUNT(*) as jumlah')
            ->groupBy('rombel_id', 'status')
            ->get()
            ->groupBy('rombel_id');

        $baris = $rombels->map(function (Rombel $rombel) use ($tanggal, $hitungan, $bolehPilih) {
            $perStatus = ($hitungan[$rombel->id] ?? collect())->pluck('jumlah', 'status');
            $terisi = $perStatus->sum();
            $total = $rombel->siswa()->count();

            return [
                'rombel' => $rombel,
                'terisi' => $terisi,
                'total' => $total,
                'hitungan' => $perStatus,
                'terkunci' => $bolehPilih ? $this->terkunci($rombel, $tanggal) : true,
            ];
        });

        return view('admin.absensi.index', [
            'tanggal' => $tanggal,
            'baris' => $baris,
            'rombelsEkspor' => Rombel::with('tahunAjaran')->orderByDesc('tahun_ajaran_id')->orderBy('tingkat')->orderBy('nama')->get(),
            'bolehPilih' => $bolehPilih,
        ]);
    }

    public function show(Request $request, Rombel $rombel, string $tanggal): View
    {
        $tgl = Carbon::parse($tanggal);

        if ($tgl->gt(Carbon::today()) || $this->libur($tgl)) {
            abort(404);
        }

        $siswa = Siswa::where('rombel_id', $rombel->id)->aktif()->orderBy('nama')->get();
        $ada = Absensi::where('rombel_id', $rombel->id)->whereDate('tanggal', $tgl)->get()->keyBy('siswa_id');
        $baris = $siswa->map(fn ($anak) => ['siswa' => $anak, 'absensi' => $ada->get($anak->id)]);

        return view('admin.absensi.show', [
            'rombel' => $rombel->load('wali'),
            'tanggal' => $tgl,
            'baris' => $baris,
            'terkunci' => $this->terkunci($rombel, $tgl),
            'rekap' => $this->rekap($rombel, $tgl),
            'logs' => AbsensiLog::with('user')->where('rombel_id', $rombel->id)->whereDate('tanggal', $tgl)->orderByDesc('id')->limit(20)->get(),
        ]);
    }

    public function buka(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'rombel_id' => ['required', 'exists:rombel,id'],
            'tanggal' => ['required', 'date'],
        ]);

        $this->eksekusiBuka($request->user(), (int) $data['rombel_id'], $data['tanggal']);

        return back()->with('status', 'kunci-dibuka');
    }

    public function kunci(Request $request): RedirectResponse
    {
        $rombel = Rombel::findOrFail($request->input('rombel_id'));

        $data = $request->validate([
            'rombel_id' => ['required', 'exists:rombel,id'],
            'tanggal' => ['required', 'date'],
        ]);

        $this->eksekusiKunci($request->user(), (int) $data['rombel_id'], $data['tanggal']);

        return back()->with('status', 'absensi-dikunci');
    }
}
