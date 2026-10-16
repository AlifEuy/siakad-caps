<?php

namespace App\Actions\Rombel;

use App\Models\Rombel;
use Illuminate\Support\Facades\DB;

class SimpanRombel
{
    public function handle(array $data, ?Rombel $rombel = null): Rombel
    {
        return DB::transaction(function () use ($data, $rombel) {
            $tingkat = (int) $data['tingkat'];
            $nama = $this->normalisasi($tingkat, (string) $data['nama']);

            $saudara = Rombel::where('tahun_ajaran_id', $data['tahun_ajaran_id'])
                ->where('tingkat', $tingkat)
                ->when($rombel, fn ($query) => $query->where('id', '!=', $rombel->id))
                ->get();

            if (! $rombel && $saudara->isNotEmpty()) {
                $telanjang = $saudara->firstWhere('nama', (string) $tingkat);

                if ($telanjang) {
                    $telanjang->update(['nama' => $this->sufiksBebas($tingkat, $saudara->pluck('nama')->push($nama))]);
                }
            }

            $isi = [...$data, 'nama' => $nama];

            if ($rombel) {
                $rombel->update($isi);

                return $rombel->refresh();
            }

            return Rombel::create($isi);
        });
    }

    public function normalisasi(int $tingkat, string $nama): string
    {
        $nama = strtoupper(trim($nama));

        if (preg_match('/^[A-Z]$/', $nama)) {
            return $tingkat.$nama;
        }

        return $nama;
    }

    private function sufiksBebas(int $tingkat, $terpakai): string
    {
        foreach (range('A', 'Z') as $huruf) {
            if (! $terpakai->contains($tingkat.$huruf)) {
                return $tingkat.$huruf;
            }
        }

        return $tingkat.'Z';
    }
}
