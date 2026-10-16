<?php

namespace App\Actions\Nilai;

use App\Models\Nilai;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Tp;
use Illuminate\Support\Facades\DB;

class SimpanNilai
{
    public function handle(Tp $tp, Rombel $rombel, array $nilai): void
    {
        $tp->loadMissing('kktp');
        $rombel->loadMissing('tahunAjaran');
        $tahunId = $rombel->tahunAjaran->efektif()->id;

        DB::transaction(function () use ($tp, $rombel, $tahunId, $nilai) {
            $ids = Siswa::where('rombel_id', $rombel->id)->aktif()->pluck('id');
            $rubrik = $tp->kktp?->only([
                'perlu_bimbingan', 'cukup', 'baik', 'sangat_baik',
            ]);

            foreach ($ids as $siswaId) {
                $isi = $nilai[$siswaId] ?? [];
                $inputDeskripsi = trim((string) ($isi['deskripsi'] ?? ''));
                $inputDeskripsi = $inputDeskripsi === '' ? null : $inputDeskripsi;
                $sumatif = $isi['sumatif'] ?? null;
                $sumatif = $sumatif === '' ? null : $sumatif;
                $formatif = $isi['formatif'] ?? null;
                $formatif = $formatif === '' ? null : $formatif;

                $deskripsi = $inputDeskripsi;

                if ($sumatif !== null && $rubrik) {
                    $otomatis = self::rubrikUntuk((int) $sumatif, $tp->kktp->ambang, $rubrik);

                    if ($deskripsi === null || in_array($deskripsi, $rubrik, true)) {
                        // Kosong atau masih berupa hasil otomatis lama (mis. "SB")
                        // ikutkan ke level terbaru agar tidak stale saat sumatif diubah.
                        $deskripsi = $otomatis;
                    }
                }

                Nilai::updateOrCreate(
                    ['tp_id' => $tp->id, 'siswa_id' => $siswaId, 'tahun_ajaran_id' => $tahunId],
                    [
                        'formatif' => $formatif,
                        'sumatif' => $sumatif,
                        'deskripsi' => $deskripsi,
                    ]
                );
            }
        });
    }

    public static function bolehIsi(Rombel $rombel): bool
    {
        $rombel->loadMissing('tahunAjaran');
        $kunci = $rombel->tahunAjaran->efektif()->kunci_nilai;

        return ! $kunci || $kunci->isFuture();
    }

    public static function levelUntuk(int $sumatif, int $ambang): string
    {
        return match (true) {
            $sumatif >= $ambang + 15 => 'sangat_baik',
            $sumatif >= $ambang => 'baik',
            $sumatif >= $ambang - 15 => 'cukup',
            default => 'perlu_bimbingan',
        };
    }

    public static function rubrikUntuk(int $sumatif, int $ambang, array $rubrik): string
    {
        return $rubrik[self::levelUntuk($sumatif, $ambang)];
    }
}
