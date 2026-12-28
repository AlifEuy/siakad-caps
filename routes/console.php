<?php

use App\Actions\Rapor\SimpanArsipRapor;
use App\Models\FinalisasiRapor;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('rapor:arsipkan', function (SimpanArsipRapor $arsip): void {
    $jumlah = 0;
    FinalisasiRapor::chunkById(100, function ($finalisasi) use ($arsip, &$jumlah): void {
        foreach ($finalisasi as $row) {
            $arsip->handle($row);
            $jumlah++;
        }
    });
    $this->info("Arsip diperiksa untuk {$jumlah} finalisasi rapor.");
})->purpose('Menyimpan arsip rapor final lama tanpa menimpa snapshot yang sudah ada');
