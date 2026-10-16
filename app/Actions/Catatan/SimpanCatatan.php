<?php

namespace App\Actions\Catatan;

use App\Models\CatatanWali;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;

class SimpanCatatan
{
    public function handle(Rombel $rombel, array $catatan): void
    {
        $rombel->loadMissing('tahunAjaran');
        $tahun = $rombel->tahunAjaran->efektif();

        DB::transaction(function () use ($rombel, $tahun, $catatan) {
            $ids = Siswa::where('rombel_id', $rombel->id)->aktif()->pluck('id');

            foreach ($ids as $siswaId) {
                $teks = trim((string) ($catatan[$siswaId] ?? ''));
                $teks = $teks === '' ? null : $teks;

                CatatanWali::updateOrCreate(
                    ['siswa_id' => $siswaId, 'tahun_ajaran_id' => $tahun->id],
                    ['teks' => $teks]
                );
            }
        });
    }
}
