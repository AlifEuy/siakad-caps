<?php

namespace App\Http\Controllers\Ppdb;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\PpdbPeriode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    private function periodeDibuka(): ?PpdbPeriode
    {
        return PpdbPeriode::with('tahunAjaran')->orderBy('tanggal_mulai')->get()->first(
            fn (PpdbPeriode $periode) => $periode->dibuka()
        );
    }

    private function draf(): ?Pendaftar
    {
        $id = session('ppdb_draf_id');

        if (! $id) {
            return null;
        }

        return Pendaftar::where('id', $id)->where('status', Pendaftar::STATUS_DRAF)->first();
    }

    private function langkahBerikutnya(Pendaftar $draf): int
    {
        if (! $draf->nama) {
            return 1;
        }

        if (! $draf->ortu_nama) {
            return 2;
        }

        if (! $draf->dok_kk || ! $draf->dok_akta || ! $draf->dok_foto) {
            return 3;
        }

        return 3;
    }

    private function bulanUsia(string $tanggalLahir, PpdbPeriode $periode): int
    {
        $acuan = Carbon::create($periode->tahunMasuk(), 7, 1);
        $lahir = Carbon::parse($tanggalLahir);

        if ($lahir->gt($acuan)) {
            return 0;
        }

        return (int) $lahir->diffInMonths($acuan);
    }

    public function daftar(Request $request): View|RedirectResponse
    {
        $periode = $this->periodeDibuka();

        if (! $periode) {
            return view('ppdb.tutup');
        }

        if ($request->filled(['nik', 'tanggal_lahir'])) {
            $draf = Pendaftar::where('periode_id', $periode->id)
                ->where('status', Pendaftar::STATUS_DRAF)
                ->where('nik', $request->input('nik'))
                ->whereDate('tanggal_lahir', $request->input('tanggal_lahir'))
                ->first();

            if ($draf) {
                session(['ppdb_draf_id' => $draf->id]);

                return redirect("/ppdb/daftar?langkah={$this->langkahBerikutnya($draf)}");
            }
        }

        $langkah = (int) $request->input('langkah', 1);
        $langkah = min(max($langkah, 1), 3);

        return view('ppdb.daftar', [
            'periode' => $periode,
            'langkah' => $langkah,
            'draf' => $this->draf(),
        ]);
    }

    public function simpanLangkah1(Request $request): RedirectResponse
    {
        $periode = $this->periodeDibuka();
        abort_unless($periode, 403, 'Pendaftaran ditutup.');

        $draf = $this->draf();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik' => [
                'required',
                'digits:16',
                Rule::unique('ppdb_pendaftar')->where('periode_id', $periode->id)->ignore($draf?->id),
            ],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'jk' => ['required', Rule::in(['L', 'P'])],
            'agama' => ['required', 'string', 'max:30'],
            'jalur' => ['required', Rule::in(Pendaftar::JALUR)],
            'jarak_meter' => ['nullable', 'integer', 'min:0'],
            'alamat' => ['required', 'string'],
        ]);

        $bulan = $this->bulanUsia($data['tanggal_lahir'], $periode);

        if ($bulan < $periode->usia_minimal_tahun * 12) {
            return back()->withErrors([
                'tanggal_lahir' => "Usia per 1 Juli {$periode->tahunMasuk()} belum mencapai {$periode->usia_minimal_tahun} tahun.",
            ])->withInput();
        }

        if ($draf) {
            $draf->update($data);
        } else {
            $draf = Pendaftar::create([...$data, 'periode_id' => $periode->id]);
            session(['ppdb_draf_id' => $draf->id]);
        }

        return redirect('/ppdb/daftar?langkah=2');
    }

    public function simpanLangkah2(Request $request): RedirectResponse
    {
        $draf = $this->draf();
        abort_unless($draf, 403);

        $data = $request->validate([
            'ortu_nama' => ['required', 'string', 'max:255'],
            'ortu_nik' => ['nullable', 'digits:16'],
            'ortu_pekerjaan' => ['nullable', 'string', 'max:255'],
            'ortu_kontak' => ['required', 'string', 'max:30'],
            'ortu_alamat' => ['nullable', 'string'],
        ]);

        $draf->update($data);

        return redirect('/ppdb/daftar?langkah=3');
    }

    public function simpanLangkah3(Request $request): RedirectResponse
    {
        $draf = $this->draf();
        abort_unless($draf, 403);

        $data = $request->validate([
            'dok_kk' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'dok_akta' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'dok_foto' => ['required', 'image', 'max:2048'],
        ]);

        $paths = [];
        foreach (['dok_kk', 'dok_akta', 'dok_foto'] as $kolom) {
            if ($draf->$kolom) {
                Storage::disk('public')->delete($draf->$kolom);
            }
            $paths[$kolom] = $request->file($kolom)->store("ppdb/{$draf->id}", 'public');
        }

        $draf->update($paths);

        return redirect('/ppdb/daftar?langkah=3&lengkap=1');
    }

    public function kirim(): RedirectResponse
    {
        $periode = $this->periodeDibuka();
        $draf = $this->draf();
        abort_unless($periode && $draf, 403);

        if (! $draf->nama || ! $draf->ortu_nama || ! $draf->dok_kk || ! $draf->dok_akta || ! $draf->dok_foto) {
            return redirect('/ppdb/daftar?langkah=3')->withErrors([
                'formulir' => 'Lengkapi ketiga langkah dulu sebelum mengirim.',
            ]);
        }

        DB::transaction(function () use ($periode, $draf) {
            $urutan = Pendaftar::where('periode_id', $periode->id)
                ->where('status', '!=', Pendaftar::STATUS_DRAF)
                ->count() + 1;

            $draf->update([
                'no_registrasi' => sprintf('PPDB-%d-SD01-%04d', $periode->tahunMasuk(), $urutan),
                'status' => Pendaftar::STATUS_MENUNGGU,
            ]);
        });

        session(['ppdb_baru_id' => $draf->id]);
        session()->forget('ppdb_draf_id');

        return redirect("/ppdb/sukses/{$draf->id}");
    }

    public function sukses(Pendaftar $pendaftar): View
    {
        abort_unless(session('ppdb_baru_id') === $pendaftar->id, 404);

        return view('ppdb.sukses', ['pendaftar' => $pendaftar]);
    }

    public function bukti(Pendaftar $pendaftar)
    {
        abort_unless(session('ppdb_baru_id') === $pendaftar->id, 404);

        $pdf = Pdf::loadView('ppdb.bukti', ['pendaftar' => $pendaftar]);

        return $pdf->download("bukti-{$pendaftar->no_registrasi}.pdf");
    }

    public function beranda(): View
    {
        $periode = $this->periodeDibuka();

        return view('ppdb.beranda', [
            'periode' => $periode,
            'terisi' => $periode
                ? Pendaftar::where('periode_id', $periode->id)->where('status', '!=', Pendaftar::STATUS_DRAF)->count()
                : 0,
        ]);
    }
}
