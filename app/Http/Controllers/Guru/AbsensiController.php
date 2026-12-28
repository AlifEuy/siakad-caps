<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Concerns\AbsensiDasar;
use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\AbsensiLog;
use App\Models\Jadwal;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Support\Peran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    use AbsensiDasar;

    public function index(Request $request): View
    {
        abort_unless($request->user()->role === Peran::GURU_KELAS, 403);

        $user = $request->user();

        if ($user->role === Peran::GURU_MAPEL) {
            $rombelIds = Jadwal::where('pengajar_user_id', $user->id)->distinct()->pluck('rombel_id');
            $rombels = Rombel::with('tahunAjaran')->whereIn('id', $rombelIds)->orderBy('tingkat')->orderBy('nama')->get();
            $tanggal = $request->input('bulan') ? Carbon::parse($request->input('bulan').'-01') : Carbon::today();

            $ringkasan = $rombels->map(function (Rombel $rombel) use ($tanggal) {
                $hitungan = Absensi::where('rombel_id', $rombel->id)
                    ->whereMonth('tanggal', $tanggal->month)
                    ->whereYear('tanggal', $tanggal->year)
                    ->selectRaw('status, COUNT(*) as jumlah')
                    ->groupBy('status')
                    ->pluck('jumlah', 'status');

                return ['rombel' => $rombel, 'hitungan' => $hitungan];
            });

            return view('guru.absensi.rekap', [
                'ringkasan' => $ringkasan,
                'tanggal' => $tanggal,
            ]);
        }

        $rombels = Rombel::with(['tahunAjaran', 'wali'])->tahunAktif()->where('wali_user_id', $user->id)->orderByDesc('id')->get();
        $rombel = $rombels->firstWhere('id', (int) $request->input('rombel_id')) ?? $rombels->first();
        $tanggal = $request->input('tanggal') ? Carbon::parse($request->input('tanggal')) : Carbon::today();

        $baris = collect();
        $terkunci = true;
        $ditolak = null;
        $bolehIsi = false;

        if ($rombel) {
            $bolehIsi = $this->bolehIsi($user, $rombel);

            if ($tanggal->gt(Carbon::today())) {
                $ditolak = 'Tanggal belum tiba.';
            } elseif ($this->libur($tanggal)) {
                $ditolak = 'Hari libur — tidak ada presensi.';
            } else {
                $this->catatBuka($rombel, $tanggal, $user->id);
                $terkunci = $this->terkunci($rombel, $tanggal);

                if ($terkunci) {
                    $this->catatTerkunci($rombel, $tanggal);
                }

                $siswa = Siswa::where('rombel_id', $rombel->id)->aktif()->orderBy('nama')->get();
                $ada = Absensi::where('rombel_id', $rombel->id)->whereDate('tanggal', $tanggal)->get()->keyBy('siswa_id');
                $baris = $siswa->map(fn ($anak) => ['siswa' => $anak, 'absensi' => $ada->get($anak->id)]);
            }
        }

        return view('guru.absensi.index', [
            'rombels' => $rombels,
            'rombel' => $rombel,
            'tanggal' => $tanggal,
            'baris' => $baris,
            'terkunci' => $terkunci,
            'ditolak' => $ditolak,
            'bolehIsi' => $bolehIsi,
            'bolehKunci' => $rombel ? $this->bolehKunci($user, $rombel) : false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->role === Peran::GURU_KELAS, 403);

        $rombel = Rombel::findOrFail($request->input('rombel_id'));
        abort_unless($this->bolehIsi($request->user(), $rombel), 403);

        $tanggal = Carbon::parse($request->input('tanggal'));

        if ($tanggal->gt(Carbon::today()) || $this->libur($tanggal)) {
            return back()->withErrors(['tanggal' => 'Tanggal tidak bisa diisi presensi.']);
        }

        if ($this->terkunci($rombel, $tanggal)) {
            return back()->withErrors(['tanggal' => 'Presensi terkunci. Minta Admin membuka kunci.']);
        }

        $masukan = $request->validate([
            'presensi' => ['nullable', 'array'],
            'presensi.*.status' => ['nullable', 'in:hadir,izin,sakit,alpa'],
            'presensi.*.catatan' => ['nullable', 'string', 'max:255'],
            'bukti' => ['nullable', 'array'],
            'bukti.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ]);

        DB::transaction(function () use ($request, $rombel, $tanggal, $masukan) {
            foreach (Siswa::where('rombel_id', $rombel->id)->aktif()->get() as $anak) {
                $isi = $masukan['presensi'][$anak->id] ?? [];
                $data = [
                    'status' => $isi['status'] ?? 'hadir',
                    'catatan' => $isi['catatan'] ?? null,
                ];

                if ($request->hasFile("bukti.{$anak->id}")) {
                    $lama = Absensi::where('rombel_id', $rombel->id)->where('siswa_id', $anak->id)->whereDate('tanggal', $tanggal)->first();
                    if ($lama?->bukti_path) {
                        Storage::disk('public')->delete($lama->bukti_path);
                    }
                    $data['bukti_path'] = $request->file("bukti.{$anak->id}")->store("absensi/{$rombel->id}/{$tanggal->format('Y-m-d')}", 'public');
                    $data['terverifikasi'] = true;
                }

                Absensi::updateOrCreate(
                    ['rombel_id' => $rombel->id, 'siswa_id' => $anak->id, 'tanggal' => $tanggal->format('Y-m-d')],
                    $data
                );
            }

            AbsensiLog::create([
                'rombel_id' => $rombel->id,
                'tanggal' => $tanggal->format('Y-m-d'),
                'aksi' => AbsensiLog::DISIMPAN,
                'user_id' => $request->user()->id,
            ]);
        });

        return redirect()->route('guru.absensi.index', [
            'rombel_id' => $rombel->id,
            'tanggal' => $tanggal->format('Y-m-d'),
        ])->with('status', 'absensi-disimpan');
    }
}
