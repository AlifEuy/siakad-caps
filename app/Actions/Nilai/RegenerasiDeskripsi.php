<?php

namespace App\Actions\Nilai;

use App\Models\Nilai;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Tp;

class RegenerasiDeskripsi
{
    public function handle(Tp $tp, Rombel $rombel): int
    {
        $tp->loadMissing('kktp');

        if (! $tp->kktp) {
            return 0;
        }

        $terisi = 0;
        $rubrik = $tp->kktp->only(['perlu_bimbingan', 'cukup', 'baik', 'sangat_baik']);

        foreach (Siswa::where('rombel_id', $rombel->id)->pluck('id') as $siswaId) {
            $nilai = Nilai::where('tp_id', $tp->id)->where('siswa_id', $siswaId)->first();

            if ($nilai?->sumatif === null || $nilai->deskripsi) {
                continue;
            }

            $nilai->update([
                'deskripsi' => SimpanNilai::rubrikUntuk($nilai->sumatif, $tp->kktp->ambang, $rubrik),
            ]);
            $terisi++;
        }

        return $terisi;
    }
}
