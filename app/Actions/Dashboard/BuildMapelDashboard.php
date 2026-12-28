<?php

namespace App\Actions\Dashboard;

use App\Models\Ekskul;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Pengumuman;
use App\Models\ProjekP5;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tp;
use App\Models\User;
use Illuminate\Support\Carbon;

class BuildMapelDashboard
{
    public function handle(User $guru): array
    {
        $hariIni = Carbon::today();
        $namaHari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'][$hariIni->dayOfWeekIso - 1];

        $mengajarHariIni = Jadwal::with(['mapel', 'rombel.tahunAjaran'])
            ->tahunAktif()->where('pengajar_user_id', $guru->id)
            ->where('jenis', 'mapel')
            ->where('hari', $namaHari)
            ->orderBy('jam_mulai')
            ->get();

        $mapelIds = Jadwal::tahunAktif()->where('pengajar_user_id', $guru->id)
            ->where('jenis', 'mapel')
            ->distinct()
            ->pluck('mapel_id')
            ->filter()
            ->values();

        $rombelIds = Jadwal::tahunAktif()->where('pengajar_user_id', $guru->id)
            ->where('jenis', 'mapel')
            ->distinct()
            ->pluck('rombel_id')
            ->filter()
            ->values();

        $mapelCount = $mapelIds->count();
        $rombelCount = $rombelIds->count();

        $projekDibina = ProjekP5::with('tahunAjaran')->where('tahun_ajaran_id', TahunAjaran::aktif()?->id)
            ->where('pembina_user_id', $guru->id)
            ->orderByDesc('id')
            ->get();

        $ekskulDibina = Ekskul::where('pembina_user_id', $guru->id)
            ->orderBy('nama')
            ->get();

        $keterisianMapel = $this->keterisianMapel($guru, $mapelIds, $rombelIds);

        $tugasTertunda = $this->tugasTertunda($guru, $mapelIds, $rombelIds, $projekDibina, $ekskulDibina);

        return [
            'mengajarHariIni' => $mengajarHariIni,
            'namaHari' => $namaHari,
            'tahunAktif' => TahunAjaran::aktif(),
            'pengumuman' => Pengumuman::tayang()->untukPeran($guru->role)->terbaru()->limit(5)->get(),
            'mapelCount' => $mapelCount,
            'rombelCount' => $rombelCount,
            'projekDibina' => $projekDibina,
            'ekskulDibina' => $ekskulDibina,
            'keterisianMapel' => $keterisianMapel,
            'tugasTertunda' => $tugasTertunda,
        ];
    }

    private function keterisianMapel(User $guru, $mapelIds, $rombelIds): array
    {
        if ($mapelIds->isEmpty() || $rombelIds->isEmpty()) {
            return [];
        }

        $aktif = TahunAjaran::aktif();
        if (! $aktif) {
            return [];
        }

        $semesterId = $aktif->id;
        $siswaPerRombel = Siswa::whereIn('rombel_id', $rombelIds)->aktif()->get()->groupBy('rombel_id');
        $mapels = Mapel::whereIn('id', $mapelIds)->orderBy('nama')->get();
        $tpPerMapel = Tp::whereIn('mapel_id', $mapelIds)->get()->groupBy('mapel_id');
        $rombelPerMapel = Jadwal::whereIn('rombel_id', $rombelIds)
            ->tahunAktif()->where('pengajar_user_id', $guru->id)
            ->where('jenis', 'mapel')
            ->whereIn('mapel_id', $mapelIds)
            ->distinct()
            ->get(['mapel_id', 'rombel_id'])
            ->groupBy('mapel_id');
        $terisiPerTp = Nilai::whereIn('tp_id', $tpPerMapel->flatten()->pluck('id'))
            ->where('tahun_ajaran_id', $semesterId)
            ->whereIn('siswa_id', $siswaPerRombel->flatten()->pluck('id'))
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

    private function tugasTertunda(User $guru, $mapelIds, $rombelIds, $projekDibina, $ekskulDibina): array
    {
        $tugas = [];

        // Mapel belum punya nilai: cek keterisian < 100%
        $keterisian = $this->keterisianMapel($guru, $mapelIds, $rombelIds);
        foreach ($keterisian as $item) {
            if ($item['persen'] < 100) {
                $tugas[] = [
                    'pesan' => "Nilai {$item['label']} belum lengkap ({$item['persen']}%)",
                    'rute' => 'guru.nilai.index',
                    'param' => [],
                ];
            }
        }

        // Projek P5 belum dinilai (keterisian < 100%)
        foreach ($projekDibina as $projek) {
            $tugas[] = [
                'pesan' => "Projek P5 \"{$projek->judul}\" belum dinilai",
                'rute' => 'guru.p5.index',
                'param' => ['projek_id' => $projek->id],
            ];
        }

        // Ekskul belum dinilai
        foreach ($ekskulDibina as $ekskul) {
            $tugas[] = [
                'pesan' => "Ekskul {$ekskul->nama} belum dinilai",
                'rute' => 'guru.ekskul.index',
                'param' => ['ekskul_id' => $ekskul->id],
            ];
        }

        return $tugas;
    }
}
