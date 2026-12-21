<?php

namespace App\Http\Controllers\Ppdb;

use App\Actions\Ppdb\SimpanBerkasPendaftar;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ppdb\CekPerbaikanRequest;
use App\Http\Requests\Ppdb\PerbaikanBerkasRequest;
use App\Models\Pendaftar;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PerbaikanController extends Controller
{
    public function form(): View
    {
        return view('ppdb.perbaikan');
    }

    public function periksa(CekPerbaikanRequest $request): RedirectResponse
    {
        $pendaftar = Pendaftar::with('periode.tahunAjaran')
            ->where('nik', $request->validated('nik'))
            ->whereDate('tanggal_lahir', $request->validated('tanggal_lahir'))
            ->where('status', Pendaftar::STATUS_PERLU_PERBAIKAN)
            ->first();

        if (! $pendaftar) {
            return back()->withInput()->withErrors([
                'nik' => 'Data perbaikan tidak ditemukan. Periksa NIK dan tanggal lahir.',
            ]);
        }

        session([
            'ppdb_perbaikan_id' => $pendaftar->id,
            'ppdb_perbaikan_pada' => now()->timestamp,
        ]);

        return redirect()->route('ppdb.perbaikan.berkas');
    }

    public function berkas(): View|RedirectResponse
    {
        $pendaftar = $this->pendaftarSesi();

        if (! $pendaftar->adaBerkasTidakSesuai()) {
            $this->lupakanSesi();

            return redirect()->route('ppdb.status')->with('status', 'tidak-ada-perbaikan');
        }

        return view('ppdb.perbaikan-berkas', ['pendaftar' => $pendaftar]);
    }

    public function simpan(PerbaikanBerkasRequest $request, SimpanBerkasPendaftar $simpan): RedirectResponse
    {
        $pendaftar = $this->pendaftarSesi();

        foreach (array_keys(Pendaftar::BERKAS) as $jenis) {
            if ($pendaftar->statusVerifikasi($jenis) !== Pendaftar::VERIF_TIDAK_SESUAI) {
                continue;
            }

            $simpan->handle($pendaftar, $jenis, $request->file('dok_'.$jenis), true);
        }

        $pendaftar->update([
            'status' => Pendaftar::STATUS_MENUNGGU,
            'catatan_verifikasi' => null,
        ]);

        $this->lupakanSesi();

        return redirect()->route('ppdb.status')->with('status', 'berkas-perbaikan-dikirim');
    }

    private function pendaftarSesi(): Pendaftar
    {
        $id = session('ppdb_perbaikan_id');
        $dibuat = (int) session('ppdb_perbaikan_pada', 0);

        if (! $id || $dibuat === 0 || now()->timestamp - $dibuat > 1800) {
            $this->lupakanSesi();
            abort(403, 'Sesi perbaikan tidak valid. Masukkan kembali data pendaftar.');
        }

        $pendaftar = Pendaftar::with('periode.tahunAjaran')
            ->where('status', Pendaftar::STATUS_PERLU_PERBAIKAN)
            ->find($id);

        abort_unless($pendaftar, 403, 'Sesi perbaikan tidak valid. Masukkan kembali data pendaftar.');

        return $pendaftar;
    }

    private function lupakanSesi(): void
    {
        session()->forget(['ppdb_perbaikan_id', 'ppdb_perbaikan_pada']);
    }
}
