<?php

namespace App\Actions\Libur;

use App\Models\HariLibur;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SimpanHariLibur
{
    /**
     * @return array{disimpan: int, dilewati: int}
     */
    public function handle(string $keterangan, string $mulai, ?string $selesai = null): array
    {
        $disimpan = 0;
        $dilewati = 0;

        $dari = Carbon::parse($mulai)->startOfDay();
        $sampai = $selesai ? Carbon::parse($selesai)->startOfDay() : $dari->copy();

        DB::transaction(function () use ($keterangan, $dari, $sampai, &$disimpan, &$dilewati) {
            for ($tanggal = $dari->copy(); $tanggal->lte($sampai); $tanggal->addDay()) {
                $baris = HariLibur::firstOrCreate(
                    ['tanggal' => $tanggal->toDateString()],
                    ['keterangan' => $keterangan]
                );

                if ($baris->wasRecentlyCreated) {
                    $disimpan++;
                } else {
                    $dilewati++;
                }
            }
        });

        return ['disimpan' => $disimpan, 'dilewati' => $dilewati];
    }
}
