<?php

namespace App\Http\Controllers\Admin;

use App\Actions\TahunAjaran\SalinStruktur;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SalinStrukturRequest;
use App\Http\Requests\Admin\TahunAjaranRequest;
use App\Http\Requests\Admin\UpdateTahunAjaranRequest;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TahunAjaranController extends Controller
{
    public function index(): View
    {
        $tahun = TahunAjaran::orderByDesc('nama')->orderBy('semester')->get();
        $tahun->each(fn (TahunAjaran $row) => $row->setAttribute('hapus_error', $row->deletionError()));

        return view('admin.tahun-ajaran.index', ['tahun' => $tahun]);
    }

    public function create(): View
    {
        $terakhir = TahunAjaran::orderByDesc('nama')->orderByDesc('semester')->first();

        return view('admin.tahun-ajaran.create', [
            'tahunMulai' => $terakhir ? $terakhir->tahun_mulai + ($terakhir->semester === TahunAjaran::SEMESTER_GENAP ? 1 : 0) : (int) now()->format('Y'),
            'sudahAda' => TahunAjaran::get(['nama', 'semester'])->map(fn ($row) => $row->only(['nama', 'semester']))->all(),
        ]);
    }

    public function store(TahunAjaranRequest $request): RedirectResponse
    {
        TahunAjaran::create($request->validated());

        return redirect()->route('admin.tahun-ajaran.index')->with('status', 'tahun-ajaran-dibuat');
    }

    public function show(TahunAjaran $tahun): View
    {
        return view('admin.tahun-ajaran.show', [
            'tahun' => $tahun->loadCount(['rombel', 'ppdbPeriode']),
        ]);
    }

    public function edit(TahunAjaran $tahun): View
    {
        return view('admin.tahun-ajaran.edit', ['tahun' => $tahun]);
    }

    public function update(UpdateTahunAjaranRequest $request, TahunAjaran $tahun): RedirectResponse
    {
        $tahun->update($request->validated());

        return redirect()->route('admin.tahun-ajaran.index')->with('status', 'tahun-ajaran-diubah');
    }

    public function destroy(TahunAjaran $tahun): RedirectResponse
    {
        if ($pesan = $tahun->deletionError()) {
            return back()->withErrors(['tahun' => $pesan]);
        }

        $tahun->delete();

        return redirect()->route('admin.tahun-ajaran.index')->with('status', 'tahun-ajaran-dihapus');
    }

    public function salin(): View
    {
        return view('admin.tahun-ajaran.salin', [
            'tahuns' => TahunAjaran::ganjil()->orderByDesc('nama')->get(),
            'tahunAktif' => TahunAjaran::aktif(),
        ]);
    }

    public function tempel(SalinStrukturRequest $request, SalinStruktur $salin): RedirectResponse
    {
        $hasil = $salin->handle((int) $request->input('tahun_sumber_id'), (int) $request->input('tahun_tujuan_id'));

        $pesan = "{$hasil['rombel']} rombel dan {$hasil['jadwal']} jadwal disalin";

        if ($hasil['dilewati'] > 0) {
            $pesan .= ", {$hasil['dilewati']} rombel sudah ada sehingga dilewati";
        }

        return redirect()->route('admin.tahun-ajaran.index')->with('status', $pesan);
    }

    public function aktifkan(TahunAjaran $tahun): RedirectResponse
    {
        $aktif = TahunAjaran::aktif();
        if ($aktif && $tahun->tahun_mulai > $aktif->tahun_mulai) {
            $belumDiproses = Siswa::aktif()
                ->whereHas('rombel.tahunAjaran', fn ($query) => $query->where('nama', $aktif->nama))
                ->count();

            if ($belumDiproses > 0) {
                return back()->withErrors(['tahun' => "Masih ada {$belumDiproses} siswa aktif pada tahun ajaran {$aktif->nama}. Selesaikan kenaikan/kelulusan atau perbarui status siswa sebelum mengaktifkan tahun ajaran baru."]);
            }
        }

        DB::transaction(function () use ($tahun) {
            TahunAjaran::switchActiveTo($tahun);
        });

        return back()->with('status', 'tahun-ajaran-diaktifkan');
    }
}
