<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kenaikan;
use App\Models\Pendaftar;
use App\Models\Pengumuman;
use App\Models\Siswa;
use App\Queries\AmpuanGuru;
use App\Queries\RaporData;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function beranda(Request $request, AmpuanGuru $ampuan, RaporData $data): View
    {
        [$semua, $anak] = $this->anak($request, $ampuan);

        if ($kosong = $this->butuhRombel($semua, $anak)) {
            return $kosong;
        }

        $laporan = $data->untuk($anak);

        return view('orangtua.portal.beranda', [
            'semua' => $semua,
            'anak' => $anak,
            'laporan' => $laporan,
            'hadirHariIni' => Absensi::where('siswa_id', $anak->id)->whereDate('tanggal', Carbon::today())->first()?->status,
            'pengumuman' => Pengumuman::tayang()->untukPeran($request->user()->role)->terbaru()->limit(3)->get(),
            'ppdb' => Pendaftar::with('periode.tahunAjaran')->whereIn('siswa_id', $semua->pluck('id'))->orderByDesc('id')->get(),
        ]);
    }

    public function nilai(Request $request, AmpuanGuru $ampuan, RaporData $data): View
    {
        [$semua, $anak] = $this->anak($request, $ampuan);

        if ($kosong = $this->butuhRombel($semua, $anak)) {
            return $kosong;
        }

        return view('orangtua.portal.nilai', [
            'semua' => $semua,
            'anak' => $anak,
            'laporan' => $data->untuk($anak),
        ]);
    }

    public function kehadiran(Request $request, AmpuanGuru $ampuan, RaporData $data): View
    {
        [$semua, $anak] = $this->anak($request, $ampuan);

        if ($kosong = $this->butuhRombel($semua, $anak)) {
            return $kosong;
        }

        $laporan = $data->untuk($anak);
        $periode = $anak->rombel->tahunAjaran->efektif();
        $riwayat = Absensi::where('siswa_id', $anak->id)
            ->where('rombel_id', $anak->rombel_id)
            ->whereBetween('tanggal', [$periode->tanggal_mulai, $periode->tanggal_selesai])
            ->orderByDesc('tanggal')
            ->get();

        return view('orangtua.portal.kehadiran', [
            'semua' => $semua,
            'anak' => $anak,
            'laporan' => $laporan,
            'riwayat' => $riwayat,
        ]);
    }

    public function bukuRapor(Request $request, AmpuanGuru $ampuan): View
    {
        [$semua, $anak] = $this->anak($request, $ampuan);

        if (! $anak) {
            return view('orangtua.portal.kosong', ['semua' => $semua, 'anak' => null]);
        }

        $arsip = Kenaikan::with(['tahunAjaran', 'asal'])
            ->where('siswa_id', $anak->id)
            ->orderByDesc('id')
            ->get();

        return view('orangtua.portal.rapor', [
            'semua' => $semua,
            'anak' => $anak?->load('rombel.tahunAjaran'),
            'arsip' => $arsip,
            'aktifId' => $anak?->rombel?->tahun_ajaran_id,
        ]);
    }

    private function butuhRombel(object $semua, ?Siswa $anak): ?View
    {
        if (! $anak || ! $anak->rombel) {
            return view('orangtua.portal.kosong', [
                'semua' => $semua,
                'anak' => null,
                'pesan' => 'Anak ini tidak bersekolah aktif. Lihat arsip di Buku Rapor.',
            ]);
        }

        return null;
    }

    /** @return array{0: Collection, 1: ?Siswa} */
    private function anak(Request $request, AmpuanGuru $ampuan): array
    {
        $semua = Siswa::with('rombel.tahunAjaran')
            ->where('ortu_user_id', $request->user()->id)
            ->orderBy('nama')
            ->get();

        $diminta = $request->query('anak_id') ?? $request->session()->get('anak_id');
        $aktif = $ampuan->anakAktif($request->user(), $diminta ? (int) $diminta : null);

        if ($aktif) {
            $request->session()->put('anak_id', $aktif->id);
        }

        return [$semua, $aktif];
    }
}
