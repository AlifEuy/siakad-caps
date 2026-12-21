<?php

namespace App\Actions\Ppdb;

use App\Actions\Berkas\SimpanGambarWebp;
use App\Models\Pendaftar;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SimpanBerkasPendaftar
{
    public function __construct(private SimpanGambarWebp $gambar) {}

    public function handle(
        Pendaftar $pendaftar,
        string $jenis,
        UploadedFile $file,
        bool $resetVerifikasi = false,
    ): string {
        $kolom = Pendaftar::BERKAS[$jenis];
        $lama = $pendaftar->{$kolom};

        $path = $jenis === 'foto'
            ? $this->gambar->handle($file, "ppdb/{$pendaftar->id}", 800, 80, 'putih', 'dok_foto')
            : $file->store("ppdb/{$pendaftar->id}", 'public');

        if ($lama && $lama !== $path) {
            Storage::disk('public')->delete($lama);
        }

        $data = [$kolom => $path];

        if ($resetVerifikasi) {
            $data['verif_'.$jenis] = Pendaftar::VERIF_MENUNGGU;
            $data['catatan_'.$jenis] = null;
        }

        $pendaftar->update($data);

        return $path;
    }
}
