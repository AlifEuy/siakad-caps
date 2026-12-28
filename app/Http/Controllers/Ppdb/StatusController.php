<?php

namespace App\Http\Controllers\Ppdb;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatusController extends Controller
{
    public function form(): View
    {
        return view('ppdb.status', ['hasil' => null]);
    }

    public function periksa(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'no_registrasi' => ['required', 'string'],
            'tanggal_lahir' => ['required', 'date'],
        ]);

        $pendaftar = Pendaftar::with('periode.tahunAjaran')
            ->where('no_registrasi', $data['no_registrasi'])
            ->whereDate('tanggal_lahir', $data['tanggal_lahir'])
            ->where('status', '!=', Pendaftar::STATUS_DRAF)
            ->first();

        if (! $pendaftar) {
            return back()->withInput()->withErrors([
                'no_registrasi' => 'Data tidak ditemukan. Periksa nomor registrasi dan tanggal lahir.',
            ]);
        }

        return view('ppdb.status', [
            'hasil' => $pendaftar,
            'tahapan' => $this->tahapan($pendaftar),
            'peringkat' => $this->peringkat($pendaftar),
        ]);
    }

    /**
     * @return array<int, array{judul: string, deskripsi: string, selesai: bool, aktif: bool}>
     */
    private function tahapan(Pendaftar $pendaftar): array
    {
        $tahap = [
            ['judul' => 'Formulir Terkirim', 'deskripsi' => 'Data dan berkas diterima panitia.'],
            ['judul' => 'Diverifikasi Operator', 'deskripsi' => 'KK, akta, dan domisili diperiksa.'],
            ['judul' => 'Pengumuman Hasil', 'deskripsi' => 'Lolos, cadangan, atau ditolak.'],
            ['judul' => 'Daftar Ulang', 'deskripsi' => 'Bawa berkas asli ke sekretariat bagi yang lolos.'],
        ];

        $level = match ($pendaftar->status) {
            Pendaftar::STATUS_MENUNGGU => 1,
            Pendaftar::STATUS_PERLU_PERBAIKAN => 2,
            Pendaftar::STATUS_TERVERIFIKASI => 2,
            Pendaftar::STATUS_LOLOS, Pendaftar::STATUS_CADANGAN, Pendaftar::STATUS_DITOLAK => 3,
            Pendaftar::STATUS_DAFTAR_ULANG => 4,
            default => 1,
        };

        if ($pendaftar->status === Pendaftar::STATUS_PERLU_PERBAIKAN) {
            $tahap[1]['deskripsi'] = 'Ada berkas yang perlu diperbaiki. Buka menu perbaikan berkas.';
        }

        foreach ($tahap as $i => $item) {
            $tahap[$i]['selesai'] = $i + 1 < $level;
            $tahap[$i]['aktif'] = $i + 1 === $level;
        }

        return $tahap;
    }

    /**
     * @return array{urutan: int, kuota: int}|null
     */
    private function peringkat(Pendaftar $pendaftar): ?array
    {
        if (! in_array($pendaftar->status, [
            Pendaftar::STATUS_TERVERIFIKASI,
            Pendaftar::STATUS_LOLOS,
            Pendaftar::STATUS_CADANGAN,
        ], true)) {
            return null;
        }

        $kandidat = Pendaftar::with('periode')
            ->where('periode_id', $pendaftar->periode_id)
            ->where('jalur', $pendaftar->jalur)
            ->whereIn('status', [
                Pendaftar::STATUS_TERVERIFIKASI,
                Pendaftar::STATUS_LOLOS,
                Pendaftar::STATUS_CADANGAN,
            ])
            ->get()
            ->sort(function (Pendaftar $a, Pendaftar $b) {
                $usia = $b->usiaBulanPerJuli() <=> $a->usiaBulanPerJuli();

                if ($usia !== 0) {
                    return $usia;
                }

                return ($a->jarak_meter ?? PHP_INT_MAX) <=> ($b->jarak_meter ?? PHP_INT_MAX);
            })
            ->values();

        $urutan = $kandidat->search(fn ($item) => $item->id === $pendaftar->id);

        if ($urutan === false) {
            return null;
        }

        return [
            'urutan' => $urutan + 1,
            'kuota' => $pendaftar->periode->kuotaUntukJalur($pendaftar->jalur),
        ];
    }
}
