<?php

namespace Database\Seeders;

use App\Models\HariLibur;
use Illuminate\Database\Seeder;

class HariLiburSeeder extends Seeder
{
    public function run(): void
    {
        $libur = [
            ['tanggal' => '2026-08-17', 'keterangan' => 'HUT Kemerdekaan Republik Indonesia'],
            ['tanggal' => '2026-12-25', 'keterangan' => 'Hari Raya Natal'],
        ];

        foreach ($libur as $row) {
            HariLibur::updateOrCreate(
                ['tanggal' => $row['tanggal']],
                ['keterangan' => $row['keterangan']]
            );
        }
    }
}
