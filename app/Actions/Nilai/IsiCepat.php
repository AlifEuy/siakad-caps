<?php

namespace App\Actions\Nilai;

use App\Models\Nilai;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Tp;

class IsiCepat
{
    public function handle(Tp $tp, Rombel $rombel, int $sumatif): int
    {
        $terisi = 0;

        foreach (Siswa::where('rombel_id', $rombel->id)->pluck('id') as $siswaId) {
            $nilai = Nilai::firstOrNew(['tp_id' => $tp->id, 'siswa_id' => $siswaId]);

            if ($nilai->sumatif === null) {
                $nilai->sumatif = $sumatif;
                $nilai->save();
                $terisi++;
            }
        }

        return $terisi;
    }
}
