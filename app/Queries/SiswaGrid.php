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

        $anakPerOrtu = Siswa::whereIn('ortu_user_id', $siswa->pluck('ortu_user_id')->filter()->unique())
            ->selectRaw('ortu_user_id, COUNT(*) as jumlah')
            ->groupBy('ortu_user_id')
            ->pluck('jumlah', 'ortu_user_id');

        return compact('siswa', 'anakPerOrtu');
    }
}
