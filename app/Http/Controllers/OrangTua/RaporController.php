<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Http\Requests\UnduhRaporRequest;
use App\Models\FinalisasiRapor;
use App\Models\Siswa;
use App\Queries\AmpuanGuru;
use App\Queries\RaporData;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RaporController extends Controller
{
    public function index(Request $request, AmpuanGuru $ampuan): View
    {
        $anak = Siswa::with('rombel.tahunAjaran')
            ->whereIn('id', $ampuan->anakIds($request->user()))
            ->whereNotNull('rombel_id')
            ->orderBy('nama')
            ->get();

        return view('orangtua.rapor.index', ['anak' => $anak]);
    }

    public function unduh(UnduhRaporRequest $request, Siswa $siswa, RaporData $data)
    {
        abort_unless($siswa->rombel_id, 404);
        abort_unless(FinalisasiRapor::terkunci($siswa->rombel), 403);

        $pdf = Pdf::loadView('rapor.pdf', ['laporans' => [$data->untuk($siswa)]]);
        $pdf->setPaper($request->ukuranKertas(), 'portrait');

        return $request->boolean('pratinjau')
            ? $pdf->stream("rapor-{$siswa->nis}.pdf")
            : $pdf->download("rapor-{$siswa->nis}.pdf");
    }

    public function unduhP5(UnduhRaporRequest $request, Siswa $siswa, RaporData $data)
    {
        abort_unless($siswa->rombel_id, 404);
        abort_unless(FinalisasiRapor::terkunci($siswa->rombel), 403);

        $pdf = Pdf::loadView('rapor.pdf_p5', ['laporans' => [$data->untuk($siswa)]]);
        $pdf->setPaper($request->ukuranKertas(), 'portrait');

        return $request->boolean('pratinjau')
            ? $pdf->stream("rapor-p5-{$siswa->nis}.pdf")
            : $pdf->download("rapor-p5-{$siswa->nis}.pdf");
    }

    public function show(Request $request, Siswa $siswa, AmpuanGuru $ampuan, RaporData $data): View
    {
        abort_unless(in_array($siswa->id, $ampuan->anakIds($request->user()), true) && $siswa->rombel_id, 404);
        abort_unless(FinalisasiRapor::terkunci($siswa->rombel), 403);

        return view('rapor.show', ['laporan' => $data->untuk($siswa), 'konteks' => 'orang-tua']);
    }

    public function showP5(Request $request, Siswa $siswa, AmpuanGuru $ampuan, RaporData $data): View
    {
        abort_unless(in_array($siswa->id, $ampuan->anakIds($request->user()), true) && $siswa->rombel_id, 404);
        abort_unless(FinalisasiRapor::terkunci($siswa->rombel), 403);

        return view('rapor.show_p5', ['laporan' => $data->untuk($siswa), 'konteks' => 'orang-tua']);
    }

    public function pratinjau(Request $request, Siswa $siswa, AmpuanGuru $ampuan): View
    {
        abort_unless(in_array($siswa->id, $ampuan->anakIds($request->user()), true) && $siswa->rombel_id, 404);
        abort_unless(FinalisasiRapor::terkunci($siswa->rombel), 403);

        return view('rapor.pratinjau', [
            'konteks' => 'orang-tua',
            'dokumen' => 'rapor',
            'params' => [$siswa->id],
            'judul' => 'Rapor — '.$siswa->nama,
            'subjudul' => 'Kelas '.$siswa->rombel->nama,
            'kertas' => $request->input('kertas', 'A4'),
            'urlKembali' => route('orang-tua.rapor.show', [$siswa]),
        ]);
    }

    public function pratinjauP5(Request $request, Siswa $siswa, AmpuanGuru $ampuan): View
    {
        abort_unless(in_array($siswa->id, $ampuan->anakIds($request->user()), true) && $siswa->rombel_id, 404);
        abort_unless(FinalisasiRapor::terkunci($siswa->rombel), 403);

        return view('rapor.pratinjau', [
            'konteks' => 'orang-tua',
            'dokumen' => 'p5',
            'params' => [$siswa->id],
            'judul' => 'Rapor P5 — '.$siswa->nama,
            'subjudul' => 'Kelas '.$siswa->rombel->nama,
            'kertas' => $request->input('kertas', 'A4'),
            'urlKembali' => route('orang-tua.rapor.show-p5', [$siswa]),
        ]);
    }
}
