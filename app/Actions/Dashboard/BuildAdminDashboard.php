<?php

namespace App\Actions\Dashboard;

use App\Models\Absensi;
use App\Models\FinalisasiRapor;
use App\Models\Jadwal;
use App\Models\Kenaikan;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Pendaftar;
use App\Models\Pengumuman;
use App\Models\PpdbPeriode;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tp;
use App\Models\User;
use App\Queries\KesiapanRapor;
use App\Support\Peran;
use Illuminate\Support\Carbon;

class BuildAdminDashboard
{
    public function __construct(private KesiapanRapor $kesiapan) {}

    public function handle(): array
    {
        $tahunAktif = TahunAjaran::aktif();

        return [
            'totalSiswa' => Siswa::where('status', 'aktif')->count(),
            'siswaL' => Siswa::where('status', 'aktif')->where('jk', 'L')->count(),
            'siswaP' => Siswa::where('status', 'aktif')->where('jk', 'P')->count(),
            'guruKelas' => User::where('role', Peran::GURU_KELAS)->where('is_active', true)->count(),
            'guruMapel' => User::where('role', Peran::GURU_MAPEL)->where('is_active', true)->count(),
            'totalRombel' => Rombel::count(),
            'totalMapel' => Mapel::count(),
            'tahunAktif' => $tahunAktif,
            'semesterAktif' => $tahunAktif?->semester,
            'pengumuman' => Pengumuman::terbaru()->limit(5)->get(),
            'trenPresensi' => $this->trenPresensi(),
            'komposisiTingkat' => $this->komposisiTingkat(),
            'ppdbJalur' => $this->ppdbJalur(),
            'keterisianMapel' => $this->keterisianMapel($tahunAktif),
            'kesiapanRapor' => $this->kesiapanRapor($tahunAktif),
            'perhatian' => $this->perhatian($tahunAktif),
            'mbg' => $this->mbgHariIni(),
        ];
    }

    private function trenPresensi(): array
    {
        $awal = Carbon::today()->subDays(29);

        $baris = Absensi::whereDate('tanggal', '>=', $awal)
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

    private function komposisiTingkat(): array
    {
        return Siswa::where('status', 'aktif')
            ->join('rombel', 'rombel.id', '=', 'siswa.rombel_id')
            ->selectRaw('rombel.tingkat, COUNT(*) as jumlah')
            ->groupBy('rombel.tingkat')
            ->orderBy('rombel.tingkat')
            ->get()
            ->map(fn ($row) => ['label' => 'Kelas '.$row->tingkat, 'jumlah' => (int) $row->jumlah])
            ->all();
    }

    private function ppdbJalur(): array
    {
        $periode = PpdbPeriode::orderByDesc('id')->first();

        if (! $periode) {
            return [];
        }

        return Pendaftar::where('periode_id', $periode->id)
            ->where('status', '!=', Pendaftar::STATUS_DRAF)
            ->selectRaw('jalur, COUNT(*) as jumlah')
            ->groupBy('jalur')
            ->get()
            ->map(fn ($row) => ['label' => ucfirst($row->jalur), 'jumlah' => (int) $row->jumlah])
            ->all();
    }

    private function keterisianMapel(?TahunAjaran $tahun): array
    {
        if (! $tahun) {
            return [];
        }

        $identitasId = $tahun->identitas()->id;
        $semesterId = $tahun->id;
        $rombelIds = Rombel::where('tahun_ajaran_id', $identitasId)->pluck('id');
        $siswaPerRombel = Siswa::whereIn('rombel_id', $rombelIds)->aktif()->get()->groupBy('rombel_id');
        $mapelIds = Jadwal::whereIn('rombel_id', $rombelIds)->where('jenis', 'mapel')->distinct()->pluck('mapel_id')->filter()->values();
        $mapels = Mapel::whereIn('id', $mapelIds)->orderBy('nama')->get();
        $tpPerMapel = Tp::whereIn('mapel_id', $mapelIds)->get()->groupBy('mapel_id');
        $rombelPerMapel = Jadwal::whereIn('rombel_id', $rombelIds)
            ->where('jenis', 'mapel')
            ->whereIn('mapel_id', $mapelIds)
            ->distinct()
            ->get(['mapel_id', 'rombel_id'])
            ->groupBy('mapel_id');
        $terisiPerTp = Nilai::whereIn('tp_id', $tpPerMapel->flatten()->pluck('id'))
            ->where('tahun_ajaran_id', $semesterId)
            ->whereNotNull('sumatif')
            ->selectRaw('tp_id, COUNT(*) as jumlah')
            ->groupBy('tp_id')
            ->pluck('jumlah', 'tp_id');

        $hasil = [];

        foreach ($mapels as $mapel) {
            $tps = $tpPerMapel->get($mapel->id, collect());
            $rombelMapel = $rombelPerMapel->get($mapel->id, collect())->pluck('rombel_id');
            $total = 0;
            $terisi = 0;

            foreach ($rombelMapel as $rombelId) {
                $jumlahSiswa = $siswaPerRombel->get($rombelId, collect())->count();
                $total += $jumlahSiswa * $tps->count();

                foreach ($tps as $tp) {
                    $terisi += min((int) ($terisiPerTp->get($tp->id) ?? 0), $jumlahSiswa);
                }
            }

            $hasil[] = [
                'label' => $mapel->kode,
                'persen' => $total > 0 ? (int) round($terisi / $total * 100) : 0,
            ];
        }

        return $hasil;
    }

    private function kesiapanRapor(?TahunAjaran $tahun): array
    {
        if (! $tahun) {
            return [];
        }

        $hasil = [];

        foreach (Rombel::with('tahunAjaran')->where('tahun_ajaran_id', $tahun->identitas()->id)->orderBy('tingkat')->orderBy('nama')->get() as $rombel) {
            $siap = $this->kesiapan->untukRombel($rombel, 'admin');

            $hasil[] = [
                'rombel' => $rombel->nama,
                'siap' => $siap['siap'],
                'total' => $siap['total'],
            ];
        }

        return $hasil;
    }

    private function perhatian(?TahunAjaran $tahun): array
    {
        $daftar = [];

        $ppdb = Pendaftar::whereIn('status', [Pendaftar::STATUS_MENUNGGU, Pendaftar::STATUS_PERLU_PERBAIKAN])->count();

        if ($ppdb > 0) {
            $daftar[] = ['teks' => "{$ppdb} pendaftar menunggu verifikasi atau perbaikan berkas.", 'rute' => 'admin.ppdb-pendaftar.index'];
        }

        if ($tahun) {
            $identitasId = $tahun->identitas()->id;
            $rombels = Rombel::where('tahun_ajaran_id', $identitasId)->get();
            $final = FinalisasiRapor::where('tahun_ajaran_id', $tahun->id)->pluck('rombel_id')->all();
            $belumFinal = $rombels->whereNotIn('id', $final)->count();

            if ($belumFinal > 0) {
                $daftar[] = ['teks' => "{$belumFinal} rombel belum finalisasi rapor.", 'rute' => 'admin.rapor.index'];
            }

            $sidang = Kenaikan::where('tahun_ajaran_id', $identitasId)->distinct()->pluck('rombel_asal_id')->all();
            $belumSidang = collect($final)->diff($sidang)->count();

            if ($belumSidang > 0) {
                $daftar[] = ['teks' => "{$belumSidang} rombel final tapi belum sidang kenaikan.", 'rute' => 'admin.kenaikan.index'];
            }
        }

        return $daftar;
    }

    private function mbgHariIni(): array
    {
        $baris = Absensi::with('rombel')
            ->whereDate('tanggal', Carbon::today())
            ->where('status', Absensi::HADIR)
            ->selectRaw('rombel_id, COUNT(*) as jumlah')
            ->groupBy('rombel_id')
            ->get();

        $perRombel = $baris->map(fn ($row) => [
            'rombel' => $row->rombel->nama,
            'jumlah' => (int) $row->jumlah,
        ])->all();

        return ['perRombel' => $perRombel, 'total' => array_sum(array_column($perRombel, 'jumlah'))];
    }
}
