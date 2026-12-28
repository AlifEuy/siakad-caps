<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PpdbPeriodeRequest;
use App\Models\Pendaftar;
use App\Models\PpdbPeriode;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PpdbPeriodeController extends Controller
{
    public function index(): View
    {
        return view('admin.ppdb-periode.index', [
            'periode' => PpdbPeriode::with('tahunAjaran')->orderByDesc('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.ppdb-periode.create', [
            'tahun' => TahunAjaran::ganjil()->orderByDesc('nama')->get(),
            'tahunAktif' => TahunAjaran::aktif()?->identitas(),
        ]);
    }

    public function store(PpdbPeriodeRequest $request): RedirectResponse
    {
        PpdbPeriode::create($request->validated());

        return redirect()->route('admin.ppdb-periode.index')->with('status', 'periode-dibuat');
    }

    public function edit(PpdbPeriode $periode): View
    {
        return view('admin.ppdb-periode.edit', [
            'periode' => $periode,
            'tahun' => TahunAjaran::ganjil()->orderByDesc('nama')->get(),
        ]);
    }

    public function update(PpdbPeriodeRequest $request, PpdbPeriode $periode): RedirectResponse
    {
        $periode->update($request->validated());

        return redirect()->route('admin.ppdb-periode.index')->with('status', 'periode-diubah');
    }

    public function destroy(PpdbPeriode $periode): RedirectResponse
    {
        if ($periode->pendaftar()->exists()) {
            return back()->withErrors(['periode' => 'Periode berisi pendaftar sehingga tidak bisa dihapus.']);
        }

        $periode->delete();

        return redirect()->route('admin.ppdb-periode.index')->with('status', 'periode-dihapus');
    }

    public function umumkan(PpdbPeriode $periode): RedirectResponse
    {
        foreach (Pendaftar::JALUR as $jalur) {
            $kandidat = Pendaftar::with('periode')
                ->where('periode_id', $periode->id)
                ->where('jalur', $jalur)
                ->where('status', Pendaftar::STATUS_TERVERIFIKASI)
                ->get()
                ->sort(function (Pendaftar $a, Pendaftar $b) {
                    $usia = $b->usiaBulanPerJuli() <=> $a->usiaBulanPerJuli();

                    if ($usia !== 0) {
                        return $usia;
                    }

                    return ($a->jarak_meter ?? PHP_INT_MAX) <=> ($b->jarak_meter ?? PHP_INT_MAX);
                })
                ->values();

            $kuota = $periode->kuotaUntukJalur($jalur);
            $sisa = $kuota - Pendaftar::where('periode_id', $periode->id)
                ->where('jalur', $jalur)
                ->whereIn('status', [Pendaftar::STATUS_LOLOS, Pendaftar::STATUS_DAFTAR_ULANG])
                ->count();

            foreach ($kandidat as $peringkat => $pendaftar) {
                $pendaftar->update([
                    'status' => $peringkat < max(0, $sisa) ? Pendaftar::STATUS_LOLOS : Pendaftar::STATUS_CADANGAN,
                ]);
            }
        }

        return redirect()->route('admin.ppdb-pendaftar.index')->with('status', 'pengumuman-selesai');
    }

    public function tutup(PpdbPeriode $periode): RedirectResponse
    {
        if (! $periode->dibuka()) {
            return back()->withErrors(['periode' => 'Periode sudah tidak dibuka.']);
        }

        $periode->update(['ditutup_pada' => now()]);

        return back()->with('status', 'periode-ditutup');
    }

    public function buka(PpdbPeriode $periode): RedirectResponse
    {
        if (! $periode->ditutupManual()) {
            return back()->withErrors(['periode' => 'Periode tidak dalam keadaan ditutup manual.']);
        }

        $periode->update(['ditutup_pada' => null]);

        return back()->with('status', 'periode-dibuka');
    }
}
