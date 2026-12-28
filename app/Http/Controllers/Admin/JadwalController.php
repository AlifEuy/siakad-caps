<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalRequest;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Pengaturan;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $rombels = Rombel::with('tahunAjaran')->orderByDesc('id')->get();
        $aktif = TahunAjaran::aktif();
        $rombel = $rombels->firstWhere('id', (int) $request->input('rombel_id'))
            ?? ($aktif ? $rombels->first(fn (Rombel $row) => $row->tahunAjaran->nama === $aktif->nama) : $rombels->first());

        $libur = Pengaturan::current()->hari_libur ?? 'minggu';
        $hariAktif = array_values(array_filter(Jadwal::HARI, fn ($hari) => $hari !== $libur && $hari !== 'minggu'));

        $entri = collect();

        if ($rombel) {
            $entri = Jadwal::with(['mapel', 'pengajar'])
                ->where('rombel_id', $rombel->id)
                ->orderBy('jam_mulai')
                ->get()
                ->groupBy('hari');
        }

        return view('admin.jadwal.index', [
            'rombels' => $rombels,
            'rombel' => $rombel,
            'hariAktif' => $hariAktif,
            'entri' => $entri,
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.jadwal.create', $this->formData($request->input('rombel_id')));
    }

    public function store(JadwalRequest $request): RedirectResponse
    {
        $jadwal = Jadwal::create($request->validated());

        return redirect()->route('admin.jadwal.index', ['rombel_id' => $jadwal->rombel_id])->with('status', 'jadwal-dibuat');
    }

    public function edit(Jadwal $jadwal): View
    {
        return view('admin.jadwal.edit', array_merge($this->formData($jadwal->rombel_id), ['jadwal' => $jadwal]));
    }

    public function update(JadwalRequest $request, Jadwal $jadwal): RedirectResponse
    {
        $jadwal->update($request->validated());

        return redirect()->route('admin.jadwal.index', ['rombel_id' => $jadwal->rombel_id])->with('status', 'jadwal-diubah');
    }

    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        $rombelId = $jadwal->rombel_id;
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index', ['rombel_id' => $rombelId])->with('status', 'jadwal-dihapus');
    }

    private function formData(mixed $rombelTerpilih): array
    {
        $libur = Pengaturan::current()->hari_libur ?? 'minggu';

        return [
            'rombels' => Rombel::with('tahunAjaran')->orderByDesc('id')->get(),
            'rombelTerpilih' => $rombelTerpilih,
            'tahunAktif' => TahunAjaran::aktif()?->identitas() ?? TahunAjaran::ganjil()->orderByDesc('id')->first(),
            'mapels' => Mapel::orderBy('nama')->get(),
            'pengajars' => User::whereIn('role', [Peran::GURU_KELAS, Peran::GURU_MAPEL])->where('is_active', true)->orderBy('name')->get(),
            'hariAktif' => array_values(array_filter(Jadwal::HARI, fn ($hari) => $hari !== $libur && $hari !== 'minggu')),
        ];
    }
}
