<?php

namespace App\Exports;

use App\Models\Absensi;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class AbsensiExport extends StringValueBinder implements FromArray, WithCustomCsvSettings, WithCustomValueBinder, WithHeadings
{
    public function __construct(private Collection $baris, private bool $csv = false) {}

    public function headings(): array
    {
        return ['Tanggal', 'Rombel', 'Tahun Ajaran', 'NIS', 'Nama Siswa', 'Status', 'Catatan'];
    }

    public function array(): array
    {
        return $this->baris->map(function (Absensi $absensi) {
            $row = [
                $absensi->tanggal->format('Y-m-d'),
                $absensi->rombel->nama,
                $absensi->rombel->tahunAjaran->nama,
                $absensi->siswa->nis,
                $absensi->siswa->nama,
                ucfirst($absensi->status),
                $absensi->catatan ?? '',
            ];

            return array_map(function (string $nilai): string {
                // CSV tidak menyimpan tipe sel, sehingga awalan formula harus dinetralkan.
                return $this->csv && preg_match('/^[\s\x{FEFF}]*[=+\-@]/u', $nilai)
                    ? "'".$nilai
                    : $nilai;
            }, $row);
        })->all();
    }

    public function getCsvSettings(): array
    {
        return ['use_bom' => true];
    }
}
