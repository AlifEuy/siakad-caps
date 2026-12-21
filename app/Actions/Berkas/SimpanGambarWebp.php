<?php

namespace App\Actions\Berkas;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class SimpanGambarWebp
{
    public function handle(
        UploadedFile $file,
        string $direktori,
        int $maksSisi,
        int $kualitas = 80,
        string $latar = 'transparan',
        string $kunci = 'berkas',
    ): string {
        if (! function_exists('imagewebp')) {
            throw ValidationException::withMessages([
                $kunci => 'Server belum mendukung konversi WebP.',
            ]);
        }

        $isi = file_get_contents($file->getRealPath());

        if ($isi === false) {
            throw new RuntimeException('Berkas gambar tidak bisa dibaca.');
        }

        $gambar = imagecreatefromstring($isi);

        if ($gambar === false) {
            throw ValidationException::withMessages([
                $kunci => 'Berkas gambar tidak valid.',
            ]);
        }

        if (! imageistruecolor($gambar)) {
            imagepalettetotruecolor($gambar);
        }

        $lebar = imagesx($gambar);
        $tinggi = imagesy($gambar);
        $skala = min(1, $maksSisi / max($lebar, $tinggi));
        $lebarBaru = max(1, (int) round($lebar * $skala));
        $tinggiBaru = max(1, (int) round($tinggi * $skala));

        $kanvas = imagecreatetruecolor($lebarBaru, $tinggiBaru);

        if ($latar === 'putih') {
            imagealphablending($kanvas, true);
            imagefilledrectangle($kanvas, 0, 0, $lebarBaru, $tinggiBaru, imagecolorallocate($kanvas, 255, 255, 255));
        } else {
            imagealphablending($kanvas, false);
            imagesavealpha($kanvas, true);
            imagefilledrectangle($kanvas, 0, 0, $lebarBaru, $tinggiBaru, imagecolorallocatealpha($kanvas, 0, 0, 0, 127));
        }

        imagecopyresampled($kanvas, $gambar, 0, 0, 0, 0, $lebarBaru, $tinggiBaru, $lebar, $tinggi);

        ob_start();
        imagewebp($kanvas, null, $kualitas);
        $biner = ob_get_clean();

        imagedestroy($kanvas);
        imagedestroy($gambar);

        if ($biner === false || $biner === '') {
            throw new RuntimeException('Gambar WebP gagal dibuat.');
        }

        $path = trim($direktori, '/').'/'.Str::random(40).'.webp';
        Storage::disk('public')->put($path, $biner);

        return $path;
    }
}
