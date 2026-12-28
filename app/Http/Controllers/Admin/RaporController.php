<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Rapor\BukaRapor;
use App\Http\Controllers\Controller;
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
            $rombel->id => $kesiapan->untukRombel($rombel, 'admin') + ['terkunci' => Finalisasi::terkunci($rombel)],
        ]);

        return view('rapor.index', [
            'rombels' => $rombels,
            'progres' => $progres,
            'ruteRombel' => 'admin.rapor.rombel',
            'konteks' => 'admin',
        ]);
    }

    public function rombel(Rombel $rombel, KesiapanRapor $kesiapan, CatatanGrid $grid, ArsipRaporSiswa $arsip): View
    {
        return view('rapor.rombel', [
            'rombel' => $rombel->load('tahunAjaran'),
            'siap' => $kesiapan->untukRombel($rombel, 'admin'),
            'terkunci' => Finalisasi::terkunci($rombel),
            'konteks' => 'admin',
            'dokumenArsip' => $arsip->rombel($rombel),
            'catatanBaris' => $grid->data($rombel->id, null)['baris'],
        ]);
    }

    public function show(Rombel $rombel, Siswa $siswa, RaporData $data): View
    {
        $this->periksa($rombel, $siswa);

        return view('rapor.show', ['laporan' => $data->untuk($siswa), 'konteks' => 'admin']);
    }

    public function showP5(Rombel $rombel, Siswa $siswa, RaporData $data): View
    {
        $this->periksa($rombel, $siswa);

        return view('rapor.show_p5', ['laporan' => $data->untuk($siswa), 'konteks' => 'admin']);
    }

    public function buka(Rombel $rombel, BukaRapor $buka): RedirectResponse
    {
        $buka->handle($rombel);

        return back()->with('status', 'rapor-dibuka');
    }

    public function unduh(UnduhRaporRequest $request, Rombel $rombel, Siswa $siswa, RaporData $data)
    {
        $this->periksa($rombel, $siswa);

        $pdf = Pdf::loadView('rapor.pdf', ['laporans' => [$data->untuk($siswa)]]);
        $pdf->setPaper($request->ukuranKertas(), 'portrait');

        return $request->boolean('pratinjau')
            ? $pdf->stream("rapor-{$siswa->nis}.pdf")
            : $pdf->download("rapor-{$siswa->nis}.pdf");
    }

    public function unduhP5(UnduhRaporRequest $request, Rombel $rombel, Siswa $siswa, RaporData $data)
    {
        $this->periksa($rombel, $siswa);

        $pdf = Pdf::loadView('rapor.pdf_p5', ['laporans' => [$data->untuk($siswa)]]);
        $pdf->setPaper($request->ukuranKertas(), 'portrait');

        return $request->boolean('pratinjau')
            ? $pdf->stream("rapor-p5-{$siswa->nis}.pdf")
            : $pdf->download("rapor-p5-{$siswa->nis}.pdf");
    }

    public function unduhRombel(UnduhRaporRequest $request, Rombel $rombel, RaporData $data)
    {
        $laporans = Siswa::where('rombel_id', $rombel->id)->aktif()->orderBy('nama')->get()
            ->map(fn (Siswa $anak) => $data->untuk($anak))
            ->all();

        $pdf = Pdf::loadView('rapor.pdf', ['laporans' => $laporans]);
        $pdf->setPaper($request->ukuranKertas(), 'portrait');

        return $request->boolean('pratinjau')
            ? $pdf->stream("rapor-{$rombel->nama}.pdf")
            : $pdf->download("rapor-{$rombel->nama}.pdf");
    }

    public function pratinjau(UnduhRaporRequest $request, Rombel $rombel, Siswa $siswa): View
    {
        $this->periksa($rombel, $siswa);

        return view('rapor.pratinjau', [
            'konteks' => 'admin',
            'dokumen' => 'rapor',
            'params' => [$rombel->id, $siswa->id],
            'judul' => 'Rapor — '.$siswa->nama,
            'subjudul' => 'Kelas '.$rombel->nama,
            'kertas' => $request->input('kertas', 'A4'),
            'urlKembali' => route('admin.rapor.show', [$rombel, $siswa]),
        ]);
    }

    public function pratinjauP5(UnduhRaporRequest $request, Rombel $rombel, Siswa $siswa): View
    {
        $this->periksa($rombel, $siswa);

        return view('rapor.pratinjau', [
            'konteks' => 'admin',
            'dokumen' => 'p5',
            'params' => [$rombel->id, $siswa->id],
            'judul' => 'Rapor P5 — '.$siswa->nama,
            'subjudul' => 'Kelas '.$rombel->nama,
            'kertas' => $request->input('kertas', 'A4'),
            'urlKembali' => route('admin.rapor.show-p5', [$rombel, $siswa]),
        ]);
    }

    public function pratinjauRombel(UnduhRaporRequest $request, Rombel $rombel): View
    {
        return view('rapor.pratinjau', [
            'konteks' => 'admin',
            'dokumen' => 'rombel',
            'params' => [$rombel->id],
            'judul' => 'Rapor Kolektif — '.$rombel->nama,
            'subjudul' => 'Seluruh siswa rombel',
            'kertas' => $request->input('kertas', 'A4'),
            'urlKembali' => route('admin.rapor.rombel', [$rombel]),
        ]);
    }

    private function periksa(Rombel $rombel, Siswa $siswa): void
    {
        abort_unless((int) $siswa->rombel_id === (int) $rombel->id, 404);
    }
}
