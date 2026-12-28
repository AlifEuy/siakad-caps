<?php

namespace App\Actions\Rapor;

use App\Models\Absensi;
use App\Models\ArsipRapor;
use App\Models\FinalisasiRapor;
use App\Models\Kenaikan;
use App\Models\Siswa;
use App\Queries\RaporData;
use Illuminate\Support\Facades\DB;

class SimpanArsipRapor
{
    public function __construct(private RaporData $data) {}

    public function handle(FinalisasiRapor $finalisasi): void
    {
        DB::transaction(function () use ($finalisasi): void {
            $finalisasi->loadMissing(['rombel.tahunAjaran', 'rombel.wali', 'tahunAjaran']);
            $rombel = $finalisasi->rombel;
            $tahun = $finalisasi->tahunAjaran;
            $riwayatIds = Kenaikan::where('rombel_asal_id', $rombel->id)->pluck('siswa_id');
            $absensiIds = Absensi::where('rombel_id', $rombel->id)
                ->whereBetween('tanggal', [$tahun->tanggal_mulai, $tahun->tanggal_selesai])->pluck('siswa_id');
            $siswa = Siswa::where(function ($query) use ($rombel, $riwayatIds, $absensiIds): void {
                $query->where('rombel_id', $rombel->id)->orWhereIn('id', $riwayatIds)->orWhereIn('id', $absensiIds);
            })->get();

            foreach ($siswa as $anak) {
                if (ArsipRapor::where('finalisasi_rapor_id', $finalisasi->id)->where('siswa_id', $anak->id)->exists()) {
                    continue;
                }

                $laporan = $this->data->untuk($anak, $rombel, $tahun);
                $laporan['siswa'] = $anak->only(['id', 'nama', 'nis', 'nisn']);
                $laporan['rombel'] = $rombel->only(['id', 'nama', 'tingkat']);
                $laporan['tahun'] = $tahun->only(['id', 'nama', 'semester']);
                foreach (['mapel' => 'mapel', 'p5' => 'projek', 'ekskul' => 'ekskul'] as $key => $model) {
                    foreach ($laporan[$key] as &$row) {
                        $row[$model] = $row[$model]->attributesToArray();
                    }
                    unset($row);
                }
                foreach (['wali', 'ortu'] as $key) {
                    $laporan['pengesahan'][$key] = $laporan['pengesahan'][$key]?->only(['id', 'name', 'nip']);
                }
                $laporan['pengesahan']['sekolah'] = $laporan['pengesahan']['sekolah']->attributesToArray();
                $laporan['pengesahan']['tanggal'] = $finalisasi->finalized_at->locale('id')->isoFormat('D MMMM YYYY');

                ArsipRapor::firstOrCreate(['finalisasi_rapor_id' => $finalisasi->id, 'siswa_id' => $anak->id], ['data' => $laporan]);
            }
        });
    }
}
