<?php

namespace App\Queries;

use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Tp;

class KeterisianNilaiMapel
{
    public function hitung(array $rombelIds, int $periodeId, ?int $pengajarId = null): array
    {
        $tingkat = Rombel::whereIn('id', $rombelIds)->pluck('tingkat', 'id');
        $jadwal = Jadwal::whereIn('rombel_id', $rombelIds)->where('jenis', 'mapel')->whereNotNull('mapel_id')
            ->when($pengajarId !== null, fn ($query) => $query->where('pengajar_user_id', $pengajarId))
            ->get(['mapel_id', 'rombel_id']);
        $mapelIds = $jadwal->pluck('mapel_id')->unique();
        $mapels = Mapel::whereIn('id', $mapelIds)->orderBy('nama')->get();
        $tps = Tp::whereIn('mapel_id', $mapelIds)->get()->groupBy('mapel_id');
        $siswa = Siswa::aktif()->whereIn('rombel_id', $rombelIds)->get(['id', 'rombel_id']);
        $siswaPerRombel = $siswa->groupBy('rombel_id');
        $nilai = Nilai::where('tahun_ajaran_id', $periodeId)->whereIn('siswa_id', $siswa->modelKeys())
            ->whereIn('tp_id', $tps->flatten()->pluck('id'))->whereNotNull('sumatif')
            ->get(['siswa_id', 'tp_id'])->groupBy('siswa_id');

        return $mapels->map(function (Mapel $mapel) use ($tingkat, $jadwal, $tps, $siswaPerRombel, $nilai): array {
            $total = $terisi = 0;
            $rombels = $jadwal->where('mapel_id', $mapel->id)->pluck('rombel_id')->unique();
            foreach ($rombels as $rombelId) {
                $tpIds = $tps->get($mapel->id, collect())
                    ->where('fase', Tp::faseUntukTingkat($tingkat->get($rombelId)))->pluck('id');
                $anggota = $siswaPerRombel->get($rombelId, collect());
                $total += $anggota->count() * $tpIds->count();
                foreach ($anggota as $anak) {
                    $terisi += $nilai->get($anak->id, collect())->whereIn('tp_id', $tpIds)->count();
                }
            }

            return ['label' => $mapel->kode, 'persen' => $total > 0 ? (int) round($terisi / $total * 100) : 0];
        })->all();
    }
}
