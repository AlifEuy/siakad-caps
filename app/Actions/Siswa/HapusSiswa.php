<?php

namespace App\Actions\Siswa;

use App\Models\Absensi;
use App\Models\CatatanWali;
use App\Models\Nilai;
use App\Models\NilaiEkskul;
use App\Models\NilaiP5;
use App\Models\Siswa;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Support\Facades\DB;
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
            $siswa->delete();

            if ($ortuId && ! Siswa::where('ortu_user_id', $ortuId)->exists()) {
                User::where('id', $ortuId)->where('role', Peran::ORANG_TUA)->delete();
            }
        });
    }

    private function berdata(Siswa $siswa): bool
    {
        return Nilai::where('siswa_id', $siswa->id)->exists()
            || NilaiP5::where('siswa_id', $siswa->id)->exists()
            || NilaiEkskul::where('siswa_id', $siswa->id)->exists()
            || Absensi::where('siswa_id', $siswa->id)->exists()
            || CatatanWali::where('siswa_id', $siswa->id)->exists();
    }
}
