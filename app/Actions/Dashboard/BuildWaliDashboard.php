<?php

namespace App\Actions\Dashboard;

use App\Actions\Nilai\SimpanNilai;
use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Pengumuman;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tp;
use App\Models\User;
use App\Queries\KesiapanRapor;
use Illuminate\Support\Carbon;

class BuildWaliDashboard
{
    public function __construct(private KesiapanRapor $kesiapan) {}

    public function handle(User $wali): array
    {
        $hariIni = Carbon::today();
        $namaHari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'][$hariIni->dayOfWeekIso - 1];

        $rombel = Rombel::with('tahunAjaran')
            ->tahunAktif()->where('wali_user_id', $wali->id)
            ->orderByDesc('id')
            ->first();

        $jadwalHariIni = $rombel
            ? Jadwal::with(['mapel', 'pengajar'])
                ->where('rombel_id', $rombel->id)
                ->where('hari', $namaHari)
                ->orderBy('jam_mulai')
                ->get()
            : collect();

        $absensiTerisi = $rombel
            ? Absensi::where('rombel_id', $rombel->id)->whereDate('tanggal', $hariIni)->count()
            : 0;

        $kesiapanRapor = $rombel ? $this->kesiapanRapor($rombel) : [];

        return [
            'rombel' => $rombel,
            'jumlahSiswa' => $rombel ? Siswa::where('rombel_id', $rombel->id)->aktif()->count() : 0,
            'jadwalHariIni' => $jadwalHariIni,
            'absensiTerisi' => $absensiTerisi,
            'namaHari' => $namaHari,
            'tahunAktif' => TahunAjaran::aktif(),
            'pengumuman' => Pengumuman::tayang()->untukPeran($wali->role)->terbaru()->limit(5)->get(),
            'trenPresensi' => $rombel ? $this->trenPresensi($rombel) : ['label' => [], 'seri' => ['hadir' => [], 'izin' => [], 'sakit' => [], 'alpa' => []]],
            'keterisianMapel' => $rombel ? $this->keterisianMapel($rombel) : [],
            'kesiapanRapor' => $kesiapanRapor,
            'distribusiLevel' => $rombel ? $this->distribusiLevel($rombel) : [],
        ];
    }

    private function trenPresensi(Rombel $rombel): array
    {
        $awal = Carbon::today()->subDays(29);

        $periode = $rombel->tahunAjaran->efektif();

        $baris = Absensi::where('rombel_id', $rombel->id)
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

    private function keterisianMapel(Rombel $rombel): array
    {
        $rombel->loadMissing('tahunAjaran');
        $tahun = $rombel->tahunAjaran;
        if (! $tahun) {
            return [];
        }

        $semesterId = $tahun->efektif()->id;
        $siswaIds = Siswa::where('rombel_id', $rombel->id)->aktif()->pluck('id');
        $siswaCount = $siswaIds->count();
        $mapelIds = Jadwal::where('rombel_id', $rombel->id)->where('jenis', 'mapel')->distinct()->pluck('mapel_id')->filter()->values();
        $mapels = Mapel::whereIn('id', $mapelIds)->orderBy('nama')->get();
        $tpPerMapel = Tp::whereIn('mapel_id', $mapelIds)->untukTingkat($rombel->tingkat)->get()->groupBy('mapel_id');
        $terisiPerTp = Nilai::whereIn('tp_id', $tpPerMapel->flatten()->pluck('id'))
            ->where('tahun_ajaran_id', $semesterId)
            ->whereIn('siswa_id', $siswaIds)
            ->whereNotNull('sumatif')
            ->selectRaw('tp_id, COUNT(*) as jumlah')
            ->groupBy('tp_id')
            ->pluck('jumlah', 'tp_id');

        $hasil = [];

        foreach ($mapels as $mapel) {
            $tps = $tpPerMapel->get($mapel->id, collect());
            $total = $siswaCount * $tps->count();
            $terisi = 0;

            foreach ($tps as $tp) {
                $terisi += min((int) ($terisiPerTp->get($tp->id) ?? 0), $siswaCount);
            }

            $hasil[] = [
                'label' => $mapel->kode,
                'persen' => $total > 0 ? (int) round($terisi / $total * 100) : 0,
            ];
        }

        return $hasil;
    }

    private function kesiapanRapor(Rombel $rombel): array
    {
        $siap = $this->kesiapan->untukRombel($rombel, 'guru');

        return [
            ['label' => 'Siap', 'jumlah' => $siap['siap']],
            ['label' => 'Kurang', 'jumlah' => $siap['total'] - $siap['siap']],
        ];
    }

    private function distribusiLevel(Rombel $rombel): array
    {
        $rombel->loadMissing('tahunAjaran');
        $tahun = $rombel->tahunAjaran;
        if (! $tahun) {
            return [];
        }

        $semesterId = $tahun->efektif()->id;
        $siswaIds = Siswa::where('rombel_id', $rombel->id)->aktif()->pluck('id');
        $mapelIds = Jadwal::where('rombel_id', $rombel->id)->where('jenis', 'mapel')->distinct()->pluck('mapel_id')->filter()->values();
        $tpIds = Tp::whereIn('mapel_id', $mapelIds)->untukTingkat($rombel->tingkat)->pluck('id');
        $tps = Tp::with('kktp')->whereIn('id', $tpIds)->get()->keyBy('id');

        $nilai = Nilai::whereIn('tp_id', $tpIds)
            ->where('tahun_ajaran_id', $semesterId)
            ->whereIn('siswa_id', $siswaIds)
            ->whereNotNull('sumatif')
            ->get();

        $hitungan = ['sangat_baik' => 0, 'baik' => 0, 'cukup' => 0, 'perlu_bimbingan' => 0];

        foreach ($nilai as $row) {
            $tp = $tps->get($row->tp_id);
            if (! $tp || ! $tp->kktp) {
                continue;
            }
            $level = SimpanNilai::levelUntuk($row->sumatif, $tp->kktp->ambang);
            $hitungan[$level]++;
        }

        $label = [
            'sangat_baik' => 'Sangat Baik',
            'baik' => 'Baik',
            'cukup' => 'Cukup',
            'perlu_bimbingan' => 'Perlu Bimbingan',
        ];

        $hasil = [];

        foreach ($hitungan as $kunci => $jumlah) {
            $hasil[] = ['label' => $label[$kunci], 'jumlah' => $jumlah];
        }

        return $hasil;
    }
}
