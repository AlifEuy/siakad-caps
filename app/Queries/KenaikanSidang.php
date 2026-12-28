<?php

namespace App\Queries;

use App\Models\Absensi;
use App\Models\Kenaikan;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\NilaiP5;
use App\Models\ProjekP5;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Tp;

/**
 * Layar sidang satu rombel: rekomendasi warna, info rata-rata + alpa,
 * keputusan tersimpan, dan ringkasan hitung.
 */
class KenaikanSidang
{
    public function __construct(private AmpuanGuru $ampuan) {}

    /**
     * @return array{baris: list<array{siswa: Siswa, takTuntas: list<array{mapel: string, tp: int, nilai: ?int}>, p5mb: bool, rata: ?int, alpa: int, rekomendasi: string, keputusan: ?string, catatan: ?string}>, ringkasan: array{naik: int, pertimbangan: int, tinggal: int}}
     */
    public function untukRombel(Rombel $rombel): array
    {
        $rombel->loadMissing('tahunAjaran');
        $tahunId = $rombel->tahunAjaran->efektif()->id;
        $siswa = Siswa::where('rombel_id', $rombel->id)->aktif()->orderBy('nama')->get();

        $mapels = Mapel::whereIn('id', $this->ampuan->mapelRombelIds($rombel->id))->orderBy('nama')->get();
        $tps = Tp::with('kktp')->whereIn('mapel_id', $mapels->pluck('id'))->untukTingkat($rombel->tingkat)->orderBy('urutan')->get();
        $nilai = Nilai::whereIn('tp_id', $tps->pluck('id'))
            ->where('tahun_ajaran_id', $tahunId)
            ->whereIn('siswa_id', $siswa->pluck('id'))
            ->get()
            ->groupBy('siswa_id');
        $mb = NilaiP5::whereIn('projek_id', ProjekP5::where('tahun_ajaran_id', $tahunId)->pluck('id'))
            ->whereIn('siswa_id', $siswa->pluck('id'))
            ->where('predikat', 'MB')
            ->get()
            ->groupBy('siswa_id');
        $alpa = Absensi::where('rombel_id', $rombel->id)
            ->whereIn('siswa_id', $siswa->pluck('id'))
            ->where('status', Absensi::ALPA)
            ->whereBetween('tanggal', [$rombel->tahunAjaran->efektif()->tanggal_mulai, $rombel->tahunAjaran->efektif()->tanggal_selesai])
            ->selectRaw('siswa_id, COUNT(*) as jumlah')
            ->groupBy('siswa_id')
            ->pluck('jumlah', 'siswa_id');
        $putusan = Kenaikan::where('tahun_ajaran_id', $rombel->tahunAjaran->identitas()->id)
            ->whereIn('siswa_id', $siswa->pluck('id'))
            ->get()
            ->keyBy('siswa_id');

        $baris = $siswa->map(function (Siswa $anak) use ($mapels, $tps, $nilai, $mb, $alpa, $putusan, $rombel) {
            $punya = $nilai->get($anak->id, collect())->keyBy('tp_id');

            $takTuntas = $tps
                ->filter(fn ($tp) => $this->takTuntas($tp, $punya->get($tp->id)?->sumatif))
                ->map(fn ($tp) => [
                    'mapel' => $mapels->firstWhere('id', $tp->mapel_id)?->kode ?? '?',
                    'tp' => $tp->urutan,
                    'nilai' => $punya->get($tp->id)?->sumatif,
                ])
                ->values()
                ->all();

            $semuaNilai = $punya->pluck('sumatif')->filter(fn ($v) => $v !== null);
            $p5mb = $mb->has($anak->id);

            $rekomendasi = match (true) {
                count($takTuntas) > 3 || $p5mb => Kenaikan::MERAH,
                count($takTuntas) >= 1 => Kenaikan::KUNING,
                default => Kenaikan::HIJAU,
            };

            $tersimpan = $putusan->get($anak->id);

            return [
                'siswa' => $anak,
                'takTuntas' => $takTuntas,
                'p5mb' => $p5mb,
                'rata' => $semuaNilai->isNotEmpty() ? (int) round($semuaNilai->avg()) : null,
                'alpa' => (int) ($alpa->get($anak->id) ?? 0),
                'rekomendasi' => $rekomendasi,
                'keputusan' => $tersimpan?->keputusan,
                'catatan' => $tersimpan?->catatan,
                'bawaan' => $this->bawaanDefault($rombel->tingkat, $rekomendasi),
            ];
        })->all();

        return [
            'baris' => $baris,
            'ringkasan' => [
                'naik' => collect($baris)->where('rekomendasi', Kenaikan::HIJAU)->count(),
                'pertimbangan' => collect($baris)->where('rekomendasi', Kenaikan::KUNING)->count(),
                'tinggal' => collect($baris)->where('rekomendasi', Kenaikan::MERAH)->count(),
            ],
        ];
    }

    public function bawaanDefault(int $tingkat, string $rekomendasi): string
    {
        $akhir = $tingkat >= 6 ? Kenaikan::LULUS : Kenaikan::NAIK;

        return match ($rekomendasi) {
            Kenaikan::HIJAU, Kenaikan::KUNING => $akhir,
            default => Kenaikan::TINGGAL,
        };
    }

    private function takTuntas($tp, ?int $sumatif): bool
    {
        if ($sumatif === null) {
            return true;
        }

        return $tp->kktp && $sumatif < $tp->kktp->ambang;
    }
}
