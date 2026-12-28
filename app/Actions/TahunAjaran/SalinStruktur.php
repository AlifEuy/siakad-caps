<?php

namespace App\Actions\TahunAjaran;

use App\Models\Jadwal;
use App\Models\Rombel;
use Illuminate\Support\Facades\DB;

class SalinStruktur
{
    /**
     * @return array{rombel: int, jadwal: int, dilewati: int}
     */
    public function handle(int $sumberId, int $tujuanId): array
    {
        $dilewati = 0;

        return DB::transaction(function () use ($sumberId, $tujuanId, &$dilewati) {
            $petaRombel = [];

            foreach (Rombel::where('tahun_ajaran_id', $sumberId)->orderBy('tingkat')->orderBy('nama')->get() as $asal) {
                $ada = Rombel::where('tahun_ajaran_id', $tujuanId)
                    ->where('tingkat', $asal->tingkat)
                    ->where('nama', $asal->nama)
                    ->first();

                if ($ada) {
                    $dilewati++;
                    $petaRombel[$asal->id] = $ada->id;

                    continue;
                }

                $baru = Rombel::create([
                    'tahun_ajaran_id' => $tujuanId,
                    'tingkat' => $asal->tingkat,
                    'nama' => $asal->nama,
                    'wali_user_id' => $asal->wali_user_id,
                    'kapasitas' => $asal->kapasitas,
                ]);
                $petaRombel[$asal->id] = $baru->id;
            }

            $jadwal = 0;

            if ($petaRombel !== []) {
                $sudahTerjadwal = Jadwal::where('tahun_ajaran_id', $tujuanId)
                    ->whereIn('rombel_id', array_values($petaRombel))->pluck('rombel_id')->unique()->all();
                $baris = Jadwal::where('tahun_ajaran_id', $sumberId)->whereIn('rombel_id', array_keys($petaRombel))->get();

                foreach ($baris as $jadwalAsal) {
                    // Jadwal tujuan yang sudah disusun tidak diisi ulang atau ditimpa.
                    if (in_array($petaRombel[$jadwalAsal->rombel_id], $sudahTerjadwal, true)) {
                        continue;
                    }

                    Jadwal::create([
                        'tahun_ajaran_id' => $tujuanId,
                        'rombel_id' => $petaRombel[$jadwalAsal->rombel_id],
                        'hari' => $jadwalAsal->hari,
                        'jam_mulai' => $jadwalAsal->jam_mulai,
                        'jam_selesai' => $jadwalAsal->jam_selesai,
                        'jenis' => $jadwalAsal->jenis,
                        'mapel_id' => $jadwalAsal->mapel_id,
                        'kegiatan' => $jadwalAsal->kegiatan,
                        'pengajar_user_id' => $jadwalAsal->pengajar_user_id,
                    ]);
                    $jadwal++;
                }
            }

            return ['rombel' => count($petaRombel) - $dilewati, 'jadwal' => $jadwal, 'dilewati' => $dilewati];
        });
    }
}
