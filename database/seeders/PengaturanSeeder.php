<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        $pengaturan = Pengaturan::current();

        $pengaturan->fill([
            'nama_sekolah' => 'SD Negeri 1 Sukamaju',
            'npsn' => '20212345',
            'alamat' => 'Jl. Pendidikan No. 12, Sukamaju, Kec. Cibadak, Kabupaten Sukabumi 43351',
            'kepala_sekolah' => 'Dra. Siti Aminah, M.Pd.',
            'pemerintah' => 'Pemerintah Kabupaten Sukabumi',
            'dinas_pendidikan' => 'Dinas Pendidikan dan Kebudayaan',
            'kota' => 'Kabupaten Sukabumi',
            'nip_kepala_sekolah' => '197005121995032002',
            'hari_libur' => 'minggu',
            'jam_masuk' => '07:00',
            'jam_pulang' => '11:00',
        ])->save();
    }
}
