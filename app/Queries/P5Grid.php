<?php

namespace App\Queries;

use App\Models\NilaiP5;
use App\Models\ProjekP5;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;

class P5Grid
{
    public function __construct(private AmpuanGuru $ampuan) {}

    public function data(?int $projekId, ?int $rombelId, ?User $pengampu = null): array
    {
        $projekIds = $pengampu ? $this->ampuan->projekIds($pengampu) : null;
        $projeks = ProjekP5::with(['tahunAjaran', 'pembina'])
            ->when($projekIds !== null, fn ($query) => $query->whereIn('id', $projekIds))
            ->orderByDesc('id')
            ->get();

        $aktif = TahunAjaran::aktif();
        $projek = $projeks->firstWhere('id', $projekId)
            ?? ($aktif ? $projeks->firstWhere('tahun_ajaran_id', $aktif->id) : $projeks->first());
        $rombelIds = $pengampu && $projek ? $this->ampuan->rombelP5Ids($pengampu, $projek->id) : null;

        if ($rombelIds === null) {
            $rombelIds = $this->ampuan->rombelTahunIds($rombelId, $projek?->tahunAjaran->nama);
        }

        $rombels = Rombel::with('tahunAjaran')
            ->when($rombelIds !== null, fn ($query) => $query->whereIn('id', $rombelIds))
            ->orderByDesc('id')
            ->get();

        // Tanpa ampu (guru tanpa projek), rombel ikut dikosongkan.
        if ($pengampu && ! $projek) {
            $rombels = collect();
        }

        $rombel = $rombels->firstWhere('id', $rombelId) ?? $rombels->first();

        $baris = collect();
        $keterisian = ['terisi' => 0, 'total' => 0];

        if ($rombel && $projek) {
            $siswa = Siswa::where('rombel_id', $rombel->id)->aktif()->orderBy('nama')->get();
            $nilai = NilaiP5::where('projek_id', $projek->id)->whereIn('siswa_id', $siswa->pluck('id'))->get()->keyBy('siswa_id');

            $baris = $siswa->map(fn ($anak) => ['siswa' => $anak, 'nilai' => $nilai->get($anak->id)]);
            $keterisian['total'] = $siswa->count();
            $keterisian['terisi'] = $nilai->whereNotNull('predikat')->count();
        }

        return compact('projeks', 'rombels', 'projek', 'rombel', 'baris', 'keterisian');
    }
}
