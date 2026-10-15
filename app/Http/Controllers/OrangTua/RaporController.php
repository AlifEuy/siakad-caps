<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Http\Requests\UnduhRaporRequest;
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
            ->orderBy('nama')
            ->get();

        return view('orangtua.rapor.index', ['anak' => $anak]);
    }

    public function unduh(UnduhRaporRequest $request, Siswa $siswa, RaporData $data)
    {
        $pdf = Pdf::loadView('rapor.pdf', ['laporans' => [$data->untuk($siswa)]]);
        $pdf->setPaper($request->ukuranKertas(), 'portrait');

        return $pdf->download("rapor-{$siswa->nis}.pdf");
    }

    public function unduhP5(UnduhRaporRequest $request, Siswa $siswa, RaporData $data)
    {
        $pdf = Pdf::loadView('rapor.pdf_p5', ['laporans' => [$data->untuk($siswa)]]);
        $pdf->setPaper($request->ukuranKertas(), 'portrait');

        return $pdf->download("rapor-p5-{$siswa->nis}.pdf");
    }

    public function show(Request $request, Siswa $siswa, AmpuanGuru $ampuan, RaporData $data): View
    {
        abort_unless(in_array($siswa->id, $ampuan->anakIds($request->user()), true), 404);

        return view('rapor.show', ['laporan' => $data->untuk($siswa), 'konteks' => 'orang-tua']);
    }

    public function showP5(Request $request, Siswa $siswa, AmpuanGuru $ampuan, RaporData $data): View
    {
        abort_unless(in_array($siswa->id, $ampuan->anakIds($request->user()), true), 404);

        return view('rapor.show_p5', ['laporan' => $data->untuk($siswa), 'konteks' => 'orang-tua']);
    }
}
