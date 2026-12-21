<?php

namespace App\Actions\Ppdb;

use App\Models\Pendaftar;

class VerifikasiBerkasPendaftar
{
    /**
     * @param  array{verif: array<string, string>, catatan?: array<string, string|null>}  $data
     */
    public function handle(Pendaftar $pendaftar, array $data): void
    {
        $isi = [];

        foreach (array_keys(Pendaftar::BERKAS) as $jenis) {
            $kolom = Pendaftar::BERKAS[$jenis];

            if (! $pendaftar->{$kolom}) {
                $isi['verif_'.$jenis] = Pendaftar::VERIF_MENUNGGU;
                $isi['catatan_'.$jenis] = null;

                continue;
            }

            $status = $data['verif'][$jenis];
            $catatan = $data['catatan'][$jenis] ?? null;

            $isi['verif_'.$jenis] = $status;
            $isi['catatan_'.$jenis] = $status === Pendaftar::VERIF_TIDAK_SESUAI ? $catatan : null;
        }

        $pendaftar->fill($isi);
        $pendaftar->status = $pendaftar->adaBerkasTidakSesuai()
            ? Pendaftar::STATUS_PERLU_PERBAIKAN
            : ($pendaftar->status === Pendaftar::STATUS_PERLU_PERBAIKAN
                ? Pendaftar::STATUS_MENUNGGU
                : $pendaftar->status);

        $pendaftar->save();
    }
}
