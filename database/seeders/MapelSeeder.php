<?php

namespace Database\Seeders;

use App\Models\Mapel;
use Illuminate\Database\Seeder;

class MapelSeeder extends Seeder
{
    /**
     * Struktur Merdeka SD (Permendikdasmen 13/2025): IPAS mulai kelas
     * III, Bahasa Inggris wajib III-VI, Koding & KA pilihan V-VI.
     */
    public function run(): void
    {
        $mapel = [
            ['kode' => 'PAI', 'nama' => 'Pendidikan Agama dan Budi Pekerti', 'tingkat_dari' => 1, 'tingkat_sampai' => 6],
            ['kode' => 'PP', 'nama' => 'Pendidikan Pancasila', 'tingkat_dari' => 1, 'tingkat_sampai' => 6],
            ['kode' => 'BIND', 'nama' => 'Bahasa Indonesia', 'tingkat_dari' => 1, 'tingkat_sampai' => 6],
            ['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6],
            ['kode' => 'IPAS', 'nama' => 'IPAS', 'tingkat_dari' => 3, 'tingkat_sampai' => 6],
            ['kode' => 'PJOK', 'nama' => 'PJOK', 'tingkat_dari' => 1, 'tingkat_sampai' => 6],
            ['kode' => 'SBDP', 'nama' => 'Seni dan Budaya', 'tingkat_dari' => 1, 'tingkat_sampai' => 6],
            ['kode' => 'BING', 'nama' => 'Bahasa Inggris', 'tingkat_dari' => 3, 'tingkat_sampai' => 6],
            ['kode' => 'KKA', 'nama' => 'Koding dan Kecerdasan Artifisial', 'tingkat_dari' => 5, 'tingkat_sampai' => 6],
            ['kode' => 'MULOK', 'nama' => 'Muatan Lokal', 'tingkat_dari' => 1, 'tingkat_sampai' => 6, 'is_mulok' => true],
        ];

        foreach ($mapel as $row) {
            Mapel::firstOrCreate(['nama' => $row['nama']], $row);
        }
    }
}
