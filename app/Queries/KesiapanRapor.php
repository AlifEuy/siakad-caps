<?php

namespace App\Queries;

use App\Models\Absensi;
use App\Models\CatatanWali;
use App\Models\Ekskul;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\NilaiEkskul;
use App\Models\NilaiP5;
use App\Models\ProjekP5;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Tp;

/**
 * Daftar kekurangan komponen wajib per siswa + tingkat rombel.
 * Tautan mengarah ke modul sumber (isi langsung).
 */
class KesiapanRapor
{
    public function __construct(private AmpuanGuru $ampuan) {}

    /**
     * @return array{siswa: list<array{siswa: Siswa, siap: bool, kurang: list<array{pesan: string, rute: string, param: array}>>>, umum: list<string>, siap: int, total: int}
     */
    public function untukRombel(Rombel $rombel, string $prefixRute): array
    {
        $rombel->loadMissing('tahunAjaran');
        $tahun = $rombel->tahunAjaran->efektif();
        $tahunId = $tahun->id;
        $siswa = Siswa::where('rombel_id', $rombel->id)->aktif()->orderBy('nama')->get();

        $mapels = $this->mapelRombel($rombel->id);
        $projeks = ProjekP5::where('tahun_ajaran_id', $tahunId)->orderBy('id')->get();
        $wajibEkskul = Ekskul::where('jenis', Ekskul::WAJIB)->orderBy('nama')->get();

        $nilai = Nilai::whereIn('tp_id', Tp::whereIn('mapel_id', $mapels->pluck('id'))->untukTingkat($rombel->tingkat)->pluck('id'))
            ->where('tahun_ajaran_id', $tahunId)
            ->whereIn('siswa_id', $siswa->pluck('id'))
            ->whereNotNull('sumatif')
            ->get()
            ->groupBy('siswa_id');
        $p5 = NilaiP5::whereIn('projek_id', $projeks->pluck('id'))
            ->whereIn('siswa_id', $siswa->pluck('id'))
            ->whereNotNull('predikat')
            ->get()
            ->groupBy('siswa_id');
        $ekskul = NilaiEkskul::whereIn('ekskul_id', $wajibEkskul->pluck('id'))
            ->where('tahun_ajaran_id', $tahunId)
            ->whereIn('siswa_id', $siswa->pluck('id'))
            ->whereNotNull('predikat')
            ->get()
            ->groupBy('siswa_id');
        $catatan = CatatanWali::where('tahun_ajaran_id', $tahunId)
            ->whereIn('siswa_id', $siswa->pluck('id'))
            ->whereNotNull('teks')
            ->get()
            ->keyBy('siswa_id');
        $tpIdKeMapel = Tp::whereIn('mapel_id', $mapels->pluck('id'))->untukTingkat($rombel->tingkat)->pluck('mapel_id', 'id');

        $baris = $siswa->map(function (Siswa $anak) use ($mapels, $projeks, $wajibEkskul, $nilai, $p5, $ekskul, $catatan, $tpIdKeMapel, $prefixRute, $rombel) {
            $kurang = [];

            $mapelTerisi = $nilai->get($anak->id, collect())
                ->map(fn ($row) => $tpIdKeMapel->get($row->tp_id))
                ->filter()
                ->unique();

            foreach ($mapels as $mapel) {
                if (! $mapelTerisi->contains($mapel->id)) {
                    $kurang[] = [
                        'pesan' => "Nilai {$mapel->kode} belum terisi",
                        'rute' => "{$prefixRute}.nilai.index",
                        'param' => ['mapel_id' => $mapel->id, 'rombel_id' => $rombel->id],
                    ];
                }
            }

            $p5Terisi = $p5->get($anak->id, collect())->pluck('projek_id');

            foreach ($projeks as $projek) {
                if (! $p5Terisi->contains($projek->id)) {
                    $kurang[] = [
                        'pesan' => "P5 “{$projek->judul}” belum dinilai",
                        'rute' => "{$prefixRute}.p5.index",
                        'param' => ['projek_id' => $projek->id, 'rombel_id' => $rombel->id],
                    ];
                }
            }

            $ekskulTerisi = $ekskul->get($anak->id, collect())->pluck('ekskul_id');

            foreach ($wajibEkskul as $kegiatan) {
                if (! $ekskulTerisi->contains($kegiatan->id)) {
                    $kurang[] = [
                        'pesan' => "Ekskul {$kegiatan->nama} belum dinilai",
                        'rute' => "{$prefixRute}.ekskul.index",
                        'param' => ['ekskul_id' => $kegiatan->id, 'rombel_id' => $rombel->id],
                    ];
                }
            }

            if (! $catatan->has($anak->id) || trim((string) $catatan->get($anak->id)->teks) === '') {
                $kurang[] = [
                    'pesan' => 'Catatan wali belum ditulis',
                    'rute' => "{$prefixRute}.rapor.rombel",
                    'param' => ['rombel' => $rombel->id],
                    'fragmen' => 'catatan',
                ];
            }

            return ['siswa' => $anak, 'siap' => $kurang === [], 'kurang' => $kurang];
        })->all();

        $umum = [];

        if ($mapels->isEmpty()) {
            $umum[] = 'Belum ada jadwal mapel di rombel ini.';
        }

        if ($projeks->isEmpty()) {
            $umum[] = 'Belum ada projek P5 pada semester ini.';
        }

        if (! Absensi::where('rombel_id', $rombel->id)
            ->whereBetween('tanggal', [$tahun->tanggal_mulai, $tahun->tanggal_selesai])
            ->exists()) {
            $umum[] = 'Belum ada presensi pada semester ini.';
        }

        return [
            'siswa' => $baris,
            'umum' => $umum,
            'siap' => collect($baris)->where('siap', true)->count(),
            'total' => count($baris),
        ];
    }

    private function mapelRombel(int $rombelId)
    {
        return Mapel::whereIn('id', $this->ampuan->mapelRombelIds($rombelId))->orderBy('nama')->get();
    }
}
