<?php

namespace App\Queries;

use App\Models\CatatanWali;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\User;
use App\Support\Peran;

class CatatanGrid
{
    public function __construct(private AmpuanGuru $ampuan) {}

    public function data(?int $rombelId, ?User $pengampu = null): array
    {
        $rombels = collect();

        if (! $pengampu || $pengampu->role === Peran::GURU_KELAS) {
            $scopeIds = $pengampu ? null : $this->ampuan->rombelTahunIds($rombelId);
            $rombels = Rombel::with('tahunAjaran')
                ->when($pengampu, fn ($query) => $query->tahunAktif()->where('wali_user_id', $pengampu->id))
                ->when($scopeIds !== null, fn ($query) => $query->whereIn('id', $scopeIds))
                ->orderByDesc('id')
                ->get();
        }

        $rombel = $rombels->firstWhere('id', $rombelId) ?? $rombels->first();

        $baris = collect();

        if ($rombel) {
            $rombel->loadMissing('tahunAjaran');
            $siswa = Siswa::where('rombel_id', $rombel->id)->aktif()->orderBy('nama')->get();
            $catatan = CatatanWali::where('tahun_ajaran_id', $rombel->tahunAjaran->efektif()->id)
                ->whereIn('siswa_id', $siswa->pluck('id'))
                ->get()
                ->keyBy('siswa_id');

            $baris = $siswa->map(fn ($anak) => ['siswa' => $anak, 'catatan' => $catatan->get($anak->id)]);
        }

        return compact('rombels', 'rombel', 'baris');
    }
}
