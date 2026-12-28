<?php

namespace App\Queries;

use App\Actions\Nilai\SimpanNilai;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Tp;
use App\Models\User;

class NilaiGrid
{
    public function __construct(private AmpuanGuru $ampuan) {}

    public function data(?int $mapelId, ?int $rombelId, ?int $tpId, ?User $pengampu = null): array
    {
        $mapelIds = $pengampu ? $this->ampuan->mapelIds($pengampu) : null;
        $mapels = Mapel::when($mapelIds !== null, fn ($query) => $query->whereIn('id', $mapelIds))
            ->orderBy('nama')
            ->get();

        $mapel = $mapels->firstWhere('id', $mapelId) ?? $mapels->first();

        $rombelIds = $pengampu ? ($mapel ? $this->ampuan->rombelIds($pengampu, $mapel->id) : []) : null;

        if ($rombelIds === null) {
            $rombelIds = $this->ampuan->rombelAktifIds($rombelId);
        }

        $rombels = Rombel::with('tahunAjaran')
            ->when($rombelIds !== null, fn ($query) => $query->whereIn('id', $rombelIds))
            ->orderByDesc('id')
            ->get();

        $mapel = $mapels->firstWhere('id', $mapelId) ?? $mapels->first();
        $rombel = $rombels->firstWhere('id', $rombelId) ?? $rombels->first();

        $tps = $mapel && $rombel ? Tp::with('kktp')->where('mapel_id', $mapel->id)->untukTingkat($rombel->tingkat)->orderBy('urutan')->get() : collect();
        $tp = $tps->firstWhere('id', $tpId) ?? $tps->first();

        $baris = collect();
        $keterisian = ['terisi' => 0, 'total' => 0];
        $distribusi = ['perlu_bimbingan' => 0, 'cukup' => 0, 'baik' => 0, 'sangat_baik' => 0];

        if ($rombel && $tp) {
            $tahunId = $rombel->tahunAjaran->efektif()->id;
            $siswa = Siswa::where('rombel_id', $rombel->id)->aktif()->orderBy('nama')->get();
            $nilai = Nilai::where('tp_id', $tp->id)->where('tahun_ajaran_id', $tahunId)->whereIn('siswa_id', $siswa->pluck('id'))->get()->keyBy('siswa_id');

            $baris = $siswa->map(fn ($anak) => ['siswa' => $anak, 'nilai' => $nilai->get($anak->id)]);
            $keterisian['total'] = $siswa->count();
            $keterisian['terisi'] = $nilai->whereNotNull('sumatif')->count();

            if ($tp->kktp) {
                foreach ($nilai as $row) {
                    if ($row->sumatif === null) {
                        continue;
                    }
                    $distribusi[SimpanNilai::levelUntuk($row->sumatif, $tp->kktp->ambang)]++;
                }
            }
        }

        return compact('mapels', 'rombels', 'mapel', 'rombel', 'tps', 'tp', 'baris', 'keterisian', 'distribusi');
    }

    public function leger(?int $mapelId, ?int $rombelId, ?User $pengampu = null): array
    {
        $data = $this->data($mapelId, $rombelId, null, $pengampu);

        $matriks = collect();
        if ($data['rombel'] && $data['tps']->isNotEmpty()) {
            $tahunId = $data['rombel']->tahunAjaran->efektif()->id;
            $siswaIds = Siswa::where('rombel_id', $data['rombel']->id)->aktif()->pluck('id');
            $semua = Nilai::whereIn('tp_id', $data['tps']->pluck('id'))->where('tahun_ajaran_id', $tahunId)->whereIn('siswa_id', $siswaIds)->get();

            foreach ($siswaIds as $siswaId) {
                $sel = [];

                foreach ($data['tps'] as $tp) {
                    $sel[$tp->id] = $semua->firstWhere(fn ($n) => $n->siswa_id === $siswaId && $n->tp_id === $tp->id)?->formatif;
                }

                $matriks[$siswaId] = $sel;
            }
        }

        $data['matriks'] = $matriks;

        return $data;
    }
}
