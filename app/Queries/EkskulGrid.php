<?php

namespace App\Queries;

use App\Models\Ekskul;
use App\Models\NilaiEkskul;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\User;

class EkskulGrid
{
    public function __construct(private AmpuanGuru $ampuan) {}

    public function data(?int $ekskulId, ?int $rombelId, ?User $pengampu = null): array
    {
        $ekskulIds = $pengampu ? $this->ampuan->ekskulIds($pengampu) : null;
        $ekskuls = Ekskul::with('pembina')
            ->when($ekskulIds !== null, fn ($query) => $query->whereIn('id', $ekskulIds))
            ->orderBy('nama')
            ->get();

        $ekskul = $ekskuls->firstWhere('id', $ekskulId) ?? $ekskuls->first();

        $rombelIds = $pengampu && $ekskul ? $this->ampuan->rombelEkskulIds($pengampu, $ekskul->id) : null;

        if ($rombelIds === null) {
            $rombelIds = $this->ampuan->rombelAktifIds($rombelId);
        }

        $rombels = Rombel::with('tahunAjaran')
            ->when($rombelIds !== null, fn ($query) => $query->whereIn('id', $rombelIds))
            ->orderByDesc('id')
            ->get();

        if ($pengampu && ! $ekskul) {
            $rombels = collect();
        }

        $rombel = $rombels->firstWhere('id', $rombelId) ?? $rombels->first();

        $baris = collect();
        $keterisian = ['terisi' => 0, 'total' => 0];

        if ($rombel && $ekskul) {
            $rombel->loadMissing('tahunAjaran');
            $siswa = Siswa::where('rombel_id', $rombel->id)->aktif()->orderBy('nama')->get();
            $nilai = NilaiEkskul::where('ekskul_id', $ekskul->id)
                ->where('tahun_ajaran_id', $rombel->tahunAjaran->efektif()->id)
                ->whereIn('siswa_id', $siswa->pluck('id'))
                ->get()
                ->keyBy('siswa_id');

            $baris = $siswa->map(fn ($anak) => ['siswa' => $anak, 'nilai' => $nilai->get($anak->id)]);
            $keterisian['total'] = $siswa->count();
            $keterisian['terisi'] = $nilai->whereNotNull('predikat')->count();
        }

        return compact('ekskuls', 'rombels', 'ekskul', 'rombel', 'baris', 'keterisian');
    }
}
