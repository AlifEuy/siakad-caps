<?php

namespace App\Actions\Kenaikan;

use App\Models\FinalisasiRapor;
use App\Models\Rombel;
use App\Models\TahunAjaran;

class NaikSemester
{
    /**
     * @return array{ok: bool, pesan: string}
     */
    public function handle(): array
    {
        $aktif = TahunAjaran::aktif();

        if (! $aktif || $aktif->semester !== TahunAjaran::SEMESTER_GANJIL) {
            return ['ok' => false, 'pesan' => 'Naik semester hanya dari periode Ganjil yang aktif.'];
        }

        $genap = TahunAjaran::where('nama', $aktif->nama)
            ->where('semester', TahunAjaran::SEMESTER_GENAP)
            ->first();

        if (! $genap) {
            return ['ok' => false, 'pesan' => "Buat baris Genap {$aktif->nama} dulu di Tahun Ajaran."];
        }

        $rombelIds = Rombel::where('tahun_ajaran_id', $aktif->id)->pluck('id');
        $final = FinalisasiRapor::where('tahun_ajaran_id', $aktif->id)->pluck('rombel_id')->all();
        $kurang = $rombelIds->diff($final)->count();

        if ($kurang > 0) {
            return ['ok' => false, 'pesan' => "Finalisasi dulu {$kurang} rombel yang belum final."];
        }

        TahunAjaran::switchActiveTo($genap);

        return ['ok' => true, 'pesan' => "Semester Genap {$genap->nama} aktif. Isi projek P5, cek jadwal, dan kunci periode bila perlu."];
    }
}
