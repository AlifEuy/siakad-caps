<?php

namespace App\Actions\Rapor;

use App\Models\FinalisasiRapor as Finalisasi;
use App\Models\Rombel;

class BukaRapor
{
    public function handle(Rombel $rombel): void
    {
        $rombel->loadMissing('tahunAjaran');

        Finalisasi::where('rombel_id', $rombel->id)
            ->where('tahun_ajaran_id', $rombel->tahun_ajaran_id)
            ->delete();
    }
}
