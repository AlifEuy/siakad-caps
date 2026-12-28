<?php

namespace App\Queries;

use App\Models\FinalisasiRapor;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Support\Collection;

class RombelBelumFinal
{
    /**
     * @return Collection<int, string>
     */
    public function untukTahun(TahunAjaran $tahun): Collection
    {
        $final = FinalisasiRapor::query()
            ->where('tahun_ajaran_id', $tahun->id)
            ->select('rombel_id');

        return Rombel::query()
            ->where('tahun_ajaran_id', $tahun->id)
            ->whereNotIn('id', $final)
            ->orderBy('nama')
            ->pluck('nama');
    }
}
