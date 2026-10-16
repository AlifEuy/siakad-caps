<?php

namespace App\Queries;

use App\Models\Siswa;

class SiswaGrid
{
    public function data(?string $status, ?int $tahunId): array
    {
        $siswa = Siswa::with(['rombel.tahunAjaran', 'orangTua'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($tahunId, fn ($query) => $query->whereHas('rombel', fn ($q) => $q->where('tahun_ajaran_id', $tahunId)))
            ->orderBy('nama')
            ->get();

        return compact('siswa');
    }
}
