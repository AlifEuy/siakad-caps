<?php

namespace App\Http\Controllers;

use App\Exports\AbsensiExport;
use App\Http\Requests\EksporAbsensiRequest;
use App\Models\Pengaturan;
use App\Models\Rombel;
use App\Queries\LaporanAbsensi;
use App\Support\Peran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

class EksporAbsensiController extends Controller
{
    public function __invoke(EksporAbsensiRequest $request, LaporanAbsensi $laporan): Response
    {
        $data = $request->validated();
        $rombel = ! empty($data['rombel_id']) ? Rombel::with('tahunAjaran')->findOrFail($data['rombel_id']) : null;

        if ($request->user()->role !== Peran::ADMIN) {
            abort_unless($rombel && (int) $rombel->wali_user_id === (int) $request->user()->id, 403);
        }

        $baris = $laporan->untuk($rombel, $data['mulai'], $data['selesai']);
        $nama = 'absensi-'.Str::slug($rombel?->nama ?? 'semua-rombel').'-'.$data['mulai'].'-'.$data['selesai'];

        if ($data['format'] === 'pdf') {
            return Pdf::loadView('absensi.pdf', [
                'sekolah' => Pengaturan::current(),
                'rombel' => $rombel,
                'mulai' => Carbon::parse($data['mulai']),
                'selesai' => Carbon::parse($data['selesai']),
                'baris' => $baris,
                'hitungan' => $baris->countBy('status'),
            ])->setPaper('a4', 'landscape')->download($nama.'.pdf');
        }

        return Excel::download(new AbsensiExport($baris, $data['format'] === 'csv'), $nama.'.'.$data['format']);
    }
}
