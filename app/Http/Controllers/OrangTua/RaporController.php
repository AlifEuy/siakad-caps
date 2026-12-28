<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Http\Requests\UnduhRaporRequest;
use App\Models\ArsipRapor;
use App\Models\Siswa;
use App\Queries\AmpuanGuru;
use App\Queries\ArsipRaporSiswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RaporController extends Controller
{
    public function index(Request $request, AmpuanGuru $ampuan): View
    {
        $anak = Siswa::with('rombel.tahunAjaran')
            ->whereIn('id', $ampuan->anakIds($request->user()))
            ->orderBy('nama')
            ->get();

        return view('orangtua.rapor.index', ['anak' => $anak]);
    }

    public function unduh(UnduhRaporRequest $request, Siswa $siswa, ArsipRaporSiswa $data)
    {
        $arsip = $this->arsip($request, $siswa, $data);

        $pdf = Pdf::loadView('rapor.pdf', ['laporans' => [$arsip->laporan()]]);
        $pdf->setPaper($request->ukuranKertas(), 'portrait');

        return $request->boolean('pratinjau')
            ? $pdf->stream("rapor-{$siswa->nis}.pdf")
            : $pdf->download("rapor-{$siswa->nis}.pdf");
    }

    public function unduhP5(UnduhRaporRequest $request, Siswa $siswa, ArsipRaporSiswa $data)
    {
        $arsip = $this->arsip($request, $siswa, $data);

        $pdf = Pdf::loadView('rapor.pdf_p5', ['laporans' => [$arsip->laporan()]]);
        $pdf->setPaper($request->ukuranKertas(), 'portrait');

        return $request->boolean('pratinjau')
            ? $pdf->stream("rapor-p5-{$siswa->nis}.pdf")
            : $pdf->download("rapor-p5-{$siswa->nis}.pdf");
    }

    public function show(Request $request, Siswa $siswa, ArsipRaporSiswa $data): View
    {
        $arsip = $this->arsip($request, $siswa, $data);

        return view('rapor.show', ['laporan' => $arsip->laporan(), 'konteks' => 'orang-tua', 'periodeRapor' => $arsip->finalisasi->tahun_ajaran_id]);
    }

    public function showP5(Request $request, Siswa $siswa, ArsipRaporSiswa $data): View
    {
        $arsip = $this->arsip($request, $siswa, $data);

        return view('rapor.show_p5', ['laporan' => $arsip->laporan(), 'konteks' => 'orang-tua', 'periodeRapor' => $arsip->finalisasi->tahun_ajaran_id]);
    }

    public function pratinjau(Request $request, Siswa $siswa, ArsipRaporSiswa $data): View
    {
        $arsip = $this->arsip($request, $siswa, $data);

        return view('rapor.pratinjau', [
            'konteks' => 'orang-tua',
            'dokumen' => 'rapor',
            'params' => ['siswa' => $siswa->id, 'periode' => $arsip->finalisasi->tahun_ajaran_id],
            'judul' => 'Rapor — '.$siswa->nama,
            'subjudul' => 'Kelas '.$arsip->data['rombel']['nama'],
            'kertas' => $request->input('kertas', 'A4'),
            'urlKembali' => route('orang-tua.rapor.show', ['siswa' => $siswa->id, 'periode' => $arsip->finalisasi->tahun_ajaran_id]),
        ]);
    }

    public function pratinjauP5(Request $request, Siswa $siswa, ArsipRaporSiswa $data): View
    {
        $arsip = $this->arsip($request, $siswa, $data);

        return view('rapor.pratinjau', [
            'konteks' => 'orang-tua',
            'dokumen' => 'p5',
            'params' => ['siswa' => $siswa->id, 'periode' => $arsip->finalisasi->tahun_ajaran_id],
            'judul' => 'Rapor P5 — '.$siswa->nama,
            'subjudul' => 'Kelas '.$arsip->data['rombel']['nama'],
            'kertas' => $request->input('kertas', 'A4'),
            'urlKembali' => route('orang-tua.rapor.show-p5', ['siswa' => $siswa->id, 'periode' => $arsip->finalisasi->tahun_ajaran_id]),
        ]);
    }

    private function arsip(Request $request, Siswa $siswa, ArsipRaporSiswa $data): ArsipRapor
    {
        abort_unless((int) $siswa->ortu_user_id === (int) $request->user()->id, 404);
        $input = $request->validate(['periode' => ['sometimes', 'integer', 'exists:tahun_ajaran,id']]);
        $arsip = $data->untuk($siswa, isset($input['periode']) ? (int) $input['periode'] : null);
        abort_unless($arsip, 403);

        return $arsip;
    }
}
