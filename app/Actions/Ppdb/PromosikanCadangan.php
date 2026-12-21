<?php

namespace App\Actions\Ppdb;

use App\Models\Pendaftar;

class PromosikanCadangan
{
    /**
     * Promosikan cadangan menjadi lolos selama kuota jalurnya tersisa.
     *
     * @return null|string null bila berhasil, pesan galat bila kuota penuh.
     */
    public function handle(Pendaftar $pendaftar): ?string
    {
        $pendaftar->loadMissing('periode');

        if ($pendaftar->periode->sisaKuotaUntukJalur($pendaftar->jalur) <= 0) {
            return 'Kuota jalur '.ucfirst($pendaftar->jalur).' sudah penuh.';
        }

        $pendaftar->update(['status' => Pendaftar::STATUS_LOLOS]);

        return null;
    }
}
