<?php

namespace App\Actions\P5;

use App\Models\NilaiP5;
use App\Models\ProjekP5;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;

class SimpanNilaiP5
{
    public function handle(ProjekP5 $projek, Rombel $rombel, array $nilai): void
    {
        DB::transaction(function () use ($projek, $rombel, $nilai) {
            $ids = Siswa::where('rombel_id', $rombel->id)->aktif()->pluck('id');

            foreach ($ids as $siswaId) {
                $isi = $nilai[$siswaId] ?? [];
                $predikat = $isi['predikat'] ?? null;
                $predikat = $predikat === '' ? null : $predikat;
                $deskripsi = trim((string) ($isi['deskripsi'] ?? ''));
                $deskripsi = $deskripsi === '' ? null : $deskripsi;

                NilaiP5::updateOrCreate(
                    ['projek_id' => $projek->id, 'siswa_id' => $siswaId],
                    ['predikat' => $predikat, 'deskripsi' => $deskripsi]
                );
            }
        });
    }
}
