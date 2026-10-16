<?php

namespace App\Actions\Ekskul;

use App\Models\Ekskul;
use App\Models\NilaiEkskul;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;

class SimpanNilaiEkskul
{
    public function handle(Ekskul $ekskul, Rombel $rombel, array $nilai): void
    {
        $rombel->loadMissing('tahunAjaran');
        $tahun = $rombel->tahunAjaran->efektif();

        DB::transaction(function () use ($ekskul, $rombel, $tahun, $nilai) {
            $ids = Siswa::where('rombel_id', $rombel->id)->aktif()->pluck('id');

            foreach ($ids as $siswaId) {
                $isi = $nilai[$siswaId] ?? [];
                $predikat = trim((string) ($isi['predikat'] ?? ''));
                $predikat = $predikat === '' ? null : $predikat;
                $deskripsi = trim((string) ($isi['deskripsi'] ?? ''));
                $deskripsi = $deskripsi === '' ? null : $deskripsi;

                NilaiEkskul::updateOrCreate(
                    ['ekskul_id' => $ekskul->id, 'siswa_id' => $siswaId, 'tahun_ajaran_id' => $tahun->id],
                    ['predikat' => $predikat, 'deskripsi' => $deskripsi]
                );
            }
        });
    }
}
