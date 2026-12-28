<?php

namespace App\Actions\Kenaikan;

use App\Models\TahunAjaran;
use App\Queries\RombelBelumFinal;

class NaikSemester
{
    public function __construct(private RombelBelumFinal $belumFinal) {}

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

        $belumFinal = $this->belumFinal->untukTahun($aktif);

        if ($belumFinal->isNotEmpty()) {
            return [
                'ok' => false,
                'pesan' => "Finalisasi dulu {$belumFinal->count()} rombel yang belum final: {$belumFinal->implode(', ')}. Finalisasi dilakukan oleh Guru Kelas melalui menu Rapor.",
            ];
        }

        TahunAjaran::switchActiveTo($genap);

        return ['ok' => true, 'pesan' => "Semester Genap {$genap->nama} aktif. Rombel dan jadwal tetap memakai struktur tahun yang sama; isi projek P5, cek jadwal, dan kunci periode bila perlu."];
    }
}
