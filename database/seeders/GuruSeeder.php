<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Peran;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $guru = [
            ['username' => 'guru.kelas1', 'name' => 'Siti Rahmawati, S.Pd.', 'nip' => '198504122010012001', 'role' => Peran::GURU_KELAS],
            ['username' => 'guru.kelas2', 'name' => 'Budi Santoso, S.Pd.', 'nip' => '198703152011011002', 'role' => Peran::GURU_KELAS],
            ['username' => 'guru.kelas3', 'name' => 'Dewi Lestari, S.Pd.', 'nip' => '199002202012012003', 'role' => Peran::GURU_KELAS],
            ['username' => 'guru.kelas4', 'name' => 'Ahmad Fauzi, S.Pd.', 'nip' => '198611052010011004', 'role' => Peran::GURU_KELAS],
            ['username' => 'guru.kelas5', 'name' => 'Rina Kartika, S.Pd.', 'nip' => '198905172013012005', 'role' => Peran::GURU_KELAS],
            ['username' => 'guru.kelas6', 'name' => 'Hendra Gunawan, S.Pd.', 'nip' => '198401102009011006', 'role' => Peran::GURU_KELAS],
            ['username' => 'guru.pai', 'name' => 'Nurul Hidayah, S.Pd.I.', 'nip' => '199103252014022007', 'role' => Peran::GURU_MAPEL],
            ['username' => 'guru.pjok', 'name' => 'Agus Setiawan, S.Pd.', 'nip' => '198807082012011008', 'role' => Peran::GURU_MAPEL],
        ];

        foreach ($guru as $row) {
            $user = User::updateOrCreate(
                ['username' => $row['username']],
                [
                    'name' => $row['name'],
                    'nip' => $row['nip'],
                    'email' => $row['username'].'@siakad.test',
                    'password' => 'password',
                    'role' => $row['role'],
                    'is_active' => true,
                ]
            );

            if ($user->email_verified_at === null) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        }
    }
}
