<?php

namespace App\Queries;

use App\Models\Absensi;
use App\Models\Rombel;
use Illuminate\Database\Eloquent\Collection;

class LaporanAbsensi
{
    /** @return Collection<int, Absensi> */
    public function untuk(?Rombel $rombel, string $mulai, string $selesai): Collection
    {
        return Absensi::with(['siswa', 'rombel.tahunAjaran'])
            ->when($rombel, fn ($query) => $query->where('rombel_id', $rombel->id))
            ->whereDate('tanggal', '>=', $mulai)
            ->whereDate('tanggal', '<=', $selesai)
            ->orderBy('tanggal')
            ->orderBy('rombel_id')
            ->orderBy('siswa_id')
            ->get();
    }
}
