<?php

namespace App\Queries;

use App\Models\User;
use App\Support\Peran;
use Illuminate\Database\Eloquent\Builder;

class PenggunaGrid
{
    public function data(?string $peran, ?string $status): array
    {
        $pengguna = User::when($peran, fn (Builder $query) => $query->where('role', $peran))
            ->when($status, fn (Builder $query) => $query->where('is_active', $status === 'aktif'))
            ->orderBy('name')
            ->get();

        return compact('pengguna');
    }
}