<?php

namespace App\Actions\Siswa;

use App\Models\Absensi;
use App\Models\ArsipRapor;
use App\Models\CatatanWali;
use App\Models\Nilai;
use App\Models\NilaiEkskul;
use App\Models\NilaiP5;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class HapusSiswa
{
    public function handle(Siswa $siswa): void
    {
        if ($this->berdata($siswa)) {
            throw ValidationException::withMessages([
                'siswa' => 'Siswa sudah memiliki data akademik. Nonaktifkan saja agar riwayat tidak hilang.',
            ]);
        }

        DB::transaction(function () use ($siswa) {
            $ortuId = $siswa->ortu_user_id;
            $foto = $siswa->foto;
            $siswa->delete();

            if ($foto && str_starts_with($foto, 'siswa/foto/')) {
                Storage::disk('public')->delete($foto);
            }

            if ($ortuId) {
                User::find($ortuId)?->sinkronkanStatusOrtu();
            }
        });
    }

    private function berdata(Siswa $siswa): bool
    {
        return ArsipRapor::where('siswa_id', $siswa->id)->exists()
            || Nilai::where('siswa_id', $siswa->id)->exists()
            || NilaiP5::where('siswa_id', $siswa->id)->exists()
            || NilaiEkskul::where('siswa_id', $siswa->id)->exists()
            || Absensi::where('siswa_id', $siswa->id)->exists()
            || CatatanWali::where('siswa_id', $siswa->id)->exists();
    }
}
