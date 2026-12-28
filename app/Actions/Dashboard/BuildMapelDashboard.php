<?php

namespace App\Actions\Dashboard;

use App\Models\Ekskul;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Pengumuman;
use App\Models\ProjekP5;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Queries\KeterisianNilaiMapel;
use Illuminate\Support\Carbon;

class BuildMapelDashboard
{
    public function __construct(private KeterisianNilaiMapel $keterisianNilai) {}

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

        return $this->keterisianNilai->hitung($rombelIds->all(), $aktif->id, $guru->id);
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
