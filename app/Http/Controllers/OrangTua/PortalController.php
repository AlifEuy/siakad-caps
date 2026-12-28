<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\FinalisasiRapor;
use App\Models\Kenaikan;
use App\Models\Pendaftar;
use App\Models\Pengumuman;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Queries\AmpuanGuru;
use App\Queries\ArsipRaporSiswa;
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
            'hadirHariIni' => Absensi::where('siswa_id', $anak->id)->where('rombel_id', $anak->rombel_id)
                ->whereBetween('tanggal', [$laporan['tahun']->tanggal_mulai, $laporan['tahun']->tanggal_selesai])
                ->whereDate('tanggal', Carbon::today())->first()?->status,
            'pengumuman' => Pengumuman::tayang()->untukPeran($request->user()->role)->terbaru()->limit(3)->get(),
            'ppdb' => Pendaftar::with('periode.tahunAjaran')->whereIn('siswa_id', $semua->pluck('id'))->orderByDesc('id')->get(),
            'trenPresensi' => $this->trenPresensi($anak),
            'raporTerkunci' => $anak->rombel ? FinalisasiRapor::terkunci($anak->rombel) : false,
            'rekapSemester' => [
                ['label' => 'Hadir', 'jumlah' => $laporan['presensi']['hadir']],
                ['label' => 'Sakit', 'jumlah' => $laporan['presensi']['sakit']],
                ['label' => 'Izin', 'jumlah' => $laporan['presensi']['izin']],
                ['label' => 'Alpa', 'jumlah' => $laporan['presensi']['alpa']],
            ],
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

    public function bukuRapor(Request $request, AmpuanGuru $ampuan, RaporData $data, ArsipRaporSiswa $arsipSiswa): View
    {
        [$semua, $anak] = $this->anak($request, $ampuan);

        if (! $anak) {
            return view('orangtua.portal.kosong', ['semua' => $semua, 'anak' => null]);
        }

        $anak->load('rombel.tahunAjaran');
        $arsip = Kenaikan::with(['tahunAjaran', 'asal'])
            ->where('siswa_id', $anak->id)
            ->orderByDesc('id')
            ->get();

        $rombelAktif = $this->dalamTahunAktif($anak);
        $laporan = $rombelAktif ? $data->untuk($anak) : null;

        return view('orangtua.portal.rapor', [
            'semua' => $semua,
            'anak' => $anak,
            'arsip' => $arsip,
            'dokumenArsip' => $arsipSiswa->semua($anak),
            'aktifId' => $rombelAktif ? $anak->rombel->tahun_ajaran_id : null,
            'rombelAktif' => $rombelAktif,
            'periodeRapor' => $laporan['tahun']->id ?? null,
            'raporTerkunci' => $rombelAktif && FinalisasiRapor::terkunci($anak->rombel),
            'catatan' => $laporan['catatan'] ?? null,
        ]);
    }

    private function trenPresensi(Siswa $anak): array
    {
        $awal = Carbon::today()->subDays(29);
        $periode = $anak->rombel->tahunAjaran->efektif();

        $baris = Absensi::where('siswa_id', $anak->id)
            ->where('rombel_id', $anak->rombel_id)
            ->whereBetween('tanggal', [$periode->tanggal_mulai, $periode->tanggal_selesai])
            ->whereDate('tanggal', '>=', $awal)
            ->selectRaw('tanggal, status, COUNT(*) as jumlah')
            ->groupBy('tanggal', 'status')
            ->get()
            ->groupBy(fn ($row) => Carbon::parse($row->tanggal)->toDateString());

        $label = [];
        $seri = ['hadir' => [], 'izin' => [], 'sakit' => [], 'alpa' => []];

        for ($tanggal = $awal->copy(); $tanggal->lte(Carbon::today()); $tanggal->addDay()) {
            $kunci = $tanggal->toDateString();
            $label[] = $tanggal->locale('id')->isoFormat('D MMM');
            $hitungan = ($baris->get($kunci, collect()))->pluck('jumlah', 'status');

            foreach ($seri as $status => $deret) {
                $seri[$status][] = (int) ($hitungan[$status] ?? 0);
            }
        }

        return ['label' => $label, 'seri' => $seri];
    }

    private function butuhRombel(object $semua, ?Siswa $anak): ?View
    {
        if (! $anak || ! $this->dalamTahunAktif($anak)) {
            return view('orangtua.portal.kosong', [
                'semua' => $semua,
                'anak' => null,
                'pesan' => 'Belum ada rombel anak pada tahun ajaran aktif. Lihat arsip di Buku Rapor.',
            ]);
        }

        return null;
    }

    private function dalamTahunAktif(Siswa $anak): bool
    {
        $aktif = TahunAjaran::aktif();

        return $aktif !== null && $anak->status === Siswa::AKTIF
            && $anak->rombel?->tahunAjaran->nama === $aktif->nama;
    }

    /** @return array{0: Collection, 1: ?Siswa} */
    private function anak(Request $request, AmpuanGuru $ampuan): array
    {
        $semua = Siswa::with('rombel.tahunAjaran')
            ->where('ortu_user_id', $request->user()->id)
            ->orderBy('nama')
            ->get();

        $diminta = $request->query('anak_id');
        if ($diminta === null) {
            $tersimpan = $semua->firstWhere('id', (int) $request->session()->get('anak_id'));
            $diminta = $tersimpan && $this->dalamTahunAktif($tersimpan) ? $tersimpan->id : null;
        }
        $aktif = $ampuan->anakAktif($request->user(), $diminta ? (int) $diminta : null);

        if ($aktif) {
            $request->session()->put('anak_id', $aktif->id);
        }

        return [$semua, $aktif];
    }
}
