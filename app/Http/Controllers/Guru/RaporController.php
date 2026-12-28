<?php

namespace App\Http\Controllers\Guru;

use App\Actions\Catatan\SimpanCatatan;
use App\Actions\Rapor\FinalisasiRapor;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCatatanRequest;
use App\Http\Requests\UnduhRaporRequest;
use App\Models\FinalisasiRapor as Finalisasi;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Queries\AmpuanGuru;
use App\Queries\ArsipRaporSiswa;
use App\Queries\CatatanGrid;
use App\Queries\KesiapanRapor;
use App\Queries\RaporData;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RaporController extends Controller
{
    public function index(Request $request, AmpuanGuru $ampuan, KesiapanRapor $kesiapan): View
    {
        $rombels = Rombel::with('tahunAjaran')
            ->whereIn('id', $ampuan->rombelRaporIds($request->user()))
            ->orderByDesc('id')
            ->get();

        $progres = $rombels->mapWithKeys(fn (Rombel $rombel) => [
            $rombel->id => $kesiapan->untukRombel($rombel, 'guru') + ['terkunci' => Finalisasi::terkunci($rombel)],
        ]);

        return view('rapor.index', [
            'rombels' => $rombels,
            'progres' => $progres,
            'ruteRombel' => 'guru.rapor.rombel',
            'konteks' => 'guru',
        ]);
    }

    public function rombel(Rombel $rombel, Request $request, AmpuanGuru $ampuan, KesiapanRapor $kesiapan, CatatanGrid $grid, ArsipRaporSiswa $arsip): View
    {
        abort_unless($ampuan->bolehRapor($request->user(), $rombel->id), 403);

        return view('rapor.rombel', [
            'rombel' => $rombel->load('tahunAjaran'),
            'siap' => $kesiapan->untukRombel($rombel, 'guru'),
            'terkunci' => Finalisasi::terkunci($rombel),
            'konteks' => 'guru',
            'dokumenArsip' => $arsip->rombel($rombel),
            'catatanBaris' => $grid->data($rombel->id, $request->user())['baris'],
        ]);
    }

    public function show(Rombel $rombel, Siswa $siswa, Request $request, AmpuanGuru $ampuan, RaporData $data): View
    {
        $this->periksa($request, $ampuan, $rombel, $siswa);

        return view('rapor.show', ['laporan' => $data->untuk($siswa), 'konteks' => 'guru']);
    }

    public function showP5(Rombel $rombel, Siswa $siswa, Request $request, AmpuanGuru $ampuan, RaporData $data): View
    {
        $this->periksa($request, $ampuan, $rombel, $siswa);

        return view('rapor.show_p5', ['laporan' => $data->untuk($siswa), 'konteks' => 'guru']);
    }

    public function finalisasi(Rombel $rombel, Request $request, AmpuanGuru $ampuan, FinalisasiRapor $aksi): RedirectResponse
    {
        abort_unless($ampuan->bolehRapor($request->user(), $rombel->id), 403);

        $hasil = $aksi->handle($rombel, $request->user(), 'guru');

        if (! $hasil['ok']) {
            return back()->with('kekurangan', $hasil['kurang']);
        }

        return back()->with('status', 'rapor-difinalisasi');
    }

    public function unduh(UnduhRaporRequest $request, Rombel $rombel, Siswa $siswa, AmpuanGuru $ampuan, RaporData $data)
    {
        $this->periksa($request, $ampuan, $rombel, $siswa);

        $pdf = Pdf::loadView('rapor.pdf', ['laporans' => [$data->untuk($siswa)]]);
        $pdf->setPaper($request->ukuranKertas(), 'portrait');

        return $request->boolean('pratinjau')
            ? $pdf->stream("rapor-{$siswa->nis}.pdf")
            : $pdf->download("rapor-{$siswa->nis}.pdf");
    }

    public function unduhP5(UnduhRaporRequest $request, Rombel $rombel, Siswa $siswa, AmpuanGuru $ampuan, RaporData $data)
    {
        $this->periksa($request, $ampuan, $rombel, $siswa);

        $pdf = Pdf::loadView('rapor.pdf_p5', ['laporans' => [$data->untuk($siswa)]]);
        $pdf->setPaper($request->ukuranKertas(), 'portrait');

        return $request->boolean('pratinjau')
            ? $pdf->stream("rapor-p5-{$siswa->nis}.pdf")
            : $pdf->download("rapor-p5-{$siswa->nis}.pdf");
    }

    public function unduhRombel(UnduhRaporRequest $request, Rombel $rombel, AmpuanGuru $ampuan, RaporData $data)
    {
        abort_unless($ampuan->bolehRapor($request->user(), $rombel->id), 403);

        $laporans = Siswa::where('rombel_id', $rombel->id)->aktif()->orderBy('nama')->get()
            ->map(fn (Siswa $anak) => $data->untuk($anak))
            ->all();

        $pdf = Pdf::loadView('rapor.pdf', ['laporans' => $laporans]);
        $pdf->setPaper($request->ukuranKertas(), 'portrait');

        return $request->boolean('pratinjau')
            ? $pdf->stream("rapor-{$rombel->nama}.pdf")
            : $pdf->download("rapor-{$rombel->nama}.pdf");
    }

    public function pratinjau(UnduhRaporRequest $request, Rombel $rombel, Siswa $siswa, AmpuanGuru $ampuan): View
    {
        $this->periksa($request, $ampuan, $rombel, $siswa);

        return view('rapor.pratinjau', [
            'konteks' => 'guru',
            'dokumen' => 'rapor',
            'params' => [$rombel->id, $siswa->id],
            'judul' => 'Rapor — '.$siswa->nama,
            'subjudul' => 'Kelas '.$rombel->nama,
            'kertas' => $request->input('kertas', 'A4'),
            'urlKembali' => route('guru.rapor.show', [$rombel, $siswa]),
        ]);
    }

    public function pratinjauP5(UnduhRaporRequest $request, Rombel $rombel, Siswa $siswa, AmpuanGuru $ampuan): View
    {
        $this->periksa($request, $ampuan, $rombel, $siswa);

        return view('rapor.pratinjau', [
            'konteks' => 'guru',
            'dokumen' => 'p5',
            'params' => [$rombel->id, $siswa->id],
            'judul' => 'Rapor P5 — '.$siswa->nama,
            'subjudul' => 'Kelas '.$rombel->nama,
            'kertas' => $request->input('kertas', 'A4'),
            'urlKembali' => route('guru.rapor.show-p5', [$rombel, $siswa]),
        ]);
    }

    public function pratinjauRombel(UnduhRaporRequest $request, Rombel $rombel, AmpuanGuru $ampuan): View
    {
        abort_unless($ampuan->bolehRapor($request->user(), $rombel->id), 403);

        return view('rapor.pratinjau', [
            'konteks' => 'guru',
            'dokumen' => 'rombel',
            'params' => [$rombel->id],
            'judul' => 'Rapor Kolektif — '.$rombel->nama,
            'subjudul' => 'Seluruh siswa rombel',
            'kertas' => $request->input('kertas', 'A4'),
            'urlKembali' => route('guru.rapor.rombel', [$rombel]),
        ]);
    }

    public function simpanCatatan(StoreCatatanRequest $request, SimpanCatatan $simpan): RedirectResponse
    {
        $simpan->handle(
            Rombel::with('tahunAjaran')->findOrFail($request->input('rombel_id')),
            $request->input('catatan', [])
        );

        return back()->with('status', 'catatan-disimpan');
    }

    private function periksa(Request $request, AmpuanGuru $ampuan, Rombel $rombel, Siswa $siswa): void
    {
        abort_unless($ampuan->bolehRapor($request->user(), $rombel->id), 403);
        abort_unless((int) $siswa->rombel_id === (int) $rombel->id, 404);
    }
}
