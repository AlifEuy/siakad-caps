<?php

namespace App\Queries;

use App\Actions\Rapor\SimpanArsipRapor;
use App\Models\Absensi;
use App\Models\ArsipRapor;
use App\Models\FinalisasiRapor;
use App\Models\Kenaikan;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Collection;

class ArsipRaporSiswa
{
    public function __construct(private SimpanArsipRapor $simpan) {}

    /** @return Collection<int, ArsipRapor> */
    public function semua(Siswa $siswa): Collection
    {
        $rombelIds = Kenaikan::where('siswa_id', $siswa->id)->pluck('rombel_asal_id')
            ->merge(Absensi::where('siswa_id', $siswa->id)->pluck('rombel_id'))->push($siswa->rombel_id)->filter()->unique();
        $final = FinalisasiRapor::with(['rombel.tahunAjaran', 'rombel.wali', 'tahunAjaran'])->whereIn('rombel_id', $rombelIds)->get();

        foreach ($final as $row) {
            $this->simpan->handle($row);
        }

        return ArsipRapor::with('finalisasi.tahunAjaran')->where('siswa_id', $siswa->id)
            ->get()->sortByDesc(fn (ArsipRapor $arsip) => $arsip->finalisasi->tahunAjaran->tanggal_mulai?->format('Y-m-d') ?? $arsip->data['tahun']['nama'].'-'.$arsip->data['tahun']['semester'])->values();
    }

    public function untuk(Siswa $siswa, ?int $periodeId = null): ?ArsipRapor
    {
        return $this->semua($siswa)->first(fn (ArsipRapor $arsip) => $periodeId === null || (int) $arsip->finalisasi->tahun_ajaran_id === $periodeId);
    }

    /** @return Collection<int, ArsipRapor> */
    public function rombel(Rombel $rombel): Collection
    {
        foreach (FinalisasiRapor::where('rombel_id', $rombel->id)->get() as $finalisasi) {
            $this->simpan->handle($finalisasi);
        }

        return ArsipRapor::whereHas('finalisasi', fn ($query) => $query->where('rombel_id', $rombel->id))->latest('id')->get();
    }
}
