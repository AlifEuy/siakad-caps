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
        DB::transaction(function () use ($tp, $rombel, $nilai) {
            $ids = Siswa::where('rombel_id', $rombel->id)->pluck('id');

            foreach ($ids as $siswaId) {
                $isi = $nilai[$siswaId] ?? [];

                Nilai::updateOrCreate(
                    ['tp_id' => $tp->id, 'siswa_id' => $siswaId],
                    [
                        'formatif' => $isi['formatif'] ?? null,
                        'sumatif' => $isi['sumatif'] ?? null,
                        'deskripsi' => $isi['deskripsi'] ?? null,
                    ]
                );
            }
        });
    }

    public static function bolehIsi(Rombel $rombel): bool
    {
        $kunci = $rombel->tahunAjaran->kunci_nilai;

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
