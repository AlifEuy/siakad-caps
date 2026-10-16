<?php

namespace App\Actions\Guru;

use App\Models\User;
use App\Support\Peran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SimpanWaliPengganti
{
    /**
     * @param  array<int, string>  $wali  rombel_id => user_id|'baru'
     * @param  array<int, array<string, string>>  $baru  rombel_id => isian guru baru
     */
    public function handle(User $lama, array $wali, array $baru): void
    {
        DB::transaction(function () use ($lama, $wali, $baru) {
            foreach ($lama->rombelDiwalikan()->get() as $rombel) {
                $pilihan = $wali[$rombel->id] ?? null;

                if ($pilihan === 'baru') {
                    $isi = $baru[$rombel->id] ?? [];
                    $pengganti = User::create([
                        'name' => $isi['nama'],
                        'username' => $isi['username'],
                        'email' => $isi['email'],
                        'password' => Hash::make($isi['password']),
                        'role' => Peran::GURU_KELAS,
                        'is_active' => true,
                    ]);
                    $rombel->update(['wali_user_id' => $pengganti->id]);

                    continue;
                }

                $rombel->update(['wali_user_id' => (int) $pilihan]);
            }
        });
    }
}
