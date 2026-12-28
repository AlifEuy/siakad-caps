<?php

namespace App\Http\Controllers;

use App\Http\Requests\UnduhRaporRequest;
use App\Models\ArsipRapor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ArsipRaporController extends Controller
{
    public function show(UnduhRaporRequest $request, ArsipRapor $arsip, string $dokumen = 'rapor'): View
    {
        return view($dokumen === 'p5' ? 'rapor.show_p5' : 'rapor.show', [
            'laporan' => $arsip->laporan(), 'konteks' => 'arsip', 'paramsRapor' => ['arsip' => $arsip->id],
        ]);
    }

    public function unduh(UnduhRaporRequest $request, ArsipRapor $arsip, string $dokumen = 'rapor'): Response
    {
        $pdf = Pdf::loadView($dokumen === 'p5' ? 'rapor.pdf_p5' : 'rapor.pdf', ['laporans' => [$arsip->laporan()]]);
        $pdf->setPaper($request->ukuranKertas(), 'portrait');
        $nama = 'rapor-'.($dokumen === 'p5' ? 'p5-' : '').$arsip->id.'.pdf';

        return $request->boolean('pratinjau') ? $pdf->stream($nama) : $pdf->download($nama);
    }

    public function pratinjau(UnduhRaporRequest $request, ArsipRapor $arsip, string $dokumen = 'rapor'): View
    {
        return view('rapor.pratinjau', [
            'konteks' => 'arsip', 'dokumen' => $dokumen, 'params' => ['arsip' => $arsip->id],
            'judul' => 'Arsip Rapor — '.$arsip->data['siswa']['nama'],
            'subjudul' => $arsip->data['tahun']['nama'].' '.ucfirst($arsip->data['tahun']['semester']),
            'kertas' => $request->input('kertas', 'A4'),
            'urlKembali' => route('arsip.rapor.show', $arsip),
        ]);
    }
}
