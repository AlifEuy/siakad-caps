<?php

namespace App\Queries;

use App\Models\Jadwal;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Database\Eloquent\Builder;

class GuruGrid
{
    public function data(?string $tipe, ?string $status, ?int $tahunId): array
    {
        $guru = User::whereIn('role', [Peran::GURU_KELAS, Peran::GURU_MAPEL])
            ->when($tipe, fn ($query) => $query->where('role', $tipe))
            ->when($status, fn ($query) => $query->where('is_active', $status === 'aktif'))
            ->when($tahunId, fn ($query) => $query->where(fn ($q) => $this->bertugas($q, $tahunId)))
            ->orderBy('name')
            ->get();

        return compact('guru');
    }

    private function bertugas(Builder $query, int $tahunId): void
    {
        $nama = TahunAjaran::whereKey($tahunId)->value('nama');

        if (! $nama) {
            $query->whereRaw('0 = 1');

            return;
        }

        $jadwal = (new Jadwal)->getTable();
        $rombel = (new Rombel)->getTable();
        $tahun = (new TahunAjaran)->getTable();
        $pengguna = (new User)->getTable();

        $query->where(
            fn ($q) => $q->whereExists(
                fn ($ada) => $ada->selectRaw('1')->from($jadwal)
                    ->join($tahun, "{$tahun}.id", '=', "{$jadwal}.tahun_ajaran_id")
                    ->whereColumn("{$jadwal}.pengajar_user_id", "{$pengguna}.id")
                    ->where("{$tahun}.nama", $nama)
            )->orWhereExists(
                fn ($ada) => $ada->selectRaw('1')->from($rombel)
                    ->join($tahun, "{$tahun}.id", '=', "{$rombel}.tahun_ajaran_id")
                    ->whereColumn("{$rombel}.wali_user_id", "{$pengguna}.id")
                    ->where("{$tahun}.nama", $nama)
            )
        );
    }
}
