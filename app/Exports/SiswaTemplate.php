<?php

namespace App\Exports;

use App\Actions\Siswa\ImportSiswa;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SiswaTemplate implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return ImportSiswa::KOLOM;
    }

    public function array(): array
    {
        return [
            ['', '', 'Contoh Anak', 'L', '2018-05-01', '', '4A', '', 'Contoh Ortu'],
        ];
    }
}
