<?php

namespace App\Actions\Rapor;

use App\Models\FinalisasiRapor as Finalisasi;
use App\Models\Rombel;
use App\Models\User;
use App\Queries\KesiapanRapor;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class FinalisasiRapor
{
    public function __construct(private KesiapanRapor $kesiapan, private SimpanArsipRapor $arsip) {}

    /**
     * @return array{ok: bool, kurang: list<string>}
     */
    public function handle(Rombel $rombel, User $user, string $prefixRute): array
    {
        $rombel->loadMissing('tahunAjaran');

        if (Finalisasi::terkunci($rombel)) {
            return ['ok' => true, 'kurang' => []];
        }

        $siap = $this->kesiapan->untukRombel($rombel, $prefixRute);
        $kurang = collect($siap['umum']);

        foreach ($siap['siswa'] as $baris) {
            foreach ($baris['kurang'] as $item) {
                $kurang->push("{$baris['siswa']->nama}: {$item['pesan']}");
            }
        }

        $kurang = $kurang->values()->all();

        if ($kurang !== []) {
            return ['ok' => false, 'kurang' => $kurang];
        }

        DB::transaction(function () use ($rombel, $user): void {
            $finalisasi = Finalisasi::create([
                'rombel_id' => $rombel->id,
                'tahun_ajaran_id' => $rombel->tahunAjaran->efektif()->id,
                'finalized_at' => Carbon::now(),
                'finalized_by' => $user->id,
            ]);
            $this->arsip->handle($finalisasi);
        });

        return ['ok' => true, 'kurang' => []];
    }
}
