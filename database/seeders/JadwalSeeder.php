<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    /**
     * Enam jam pelajaran per hari (35 menit) dengan dua kali istirahat.
     * 07:00-07:35, 07:35-08:10, 08:10-08:45, istirahat, 09:00-09:35,
     * 09:35-10:10, istirahat, 10:25-11:00.
     */
    private const SLOT = [
        1 => ['07:00', '07:35'],
        2 => ['07:35', '08:10'],
        3 => ['08:10', '08:45'],
        4 => ['09:00', '09:35'],
        5 => ['09:35', '10:10'],
        6 => ['10:25', '11:00'],
    ];

    private const ISTIRAHAT = [
        ['08:45', '09:00'],
        ['10:10', '10:25'],
    ];

    public function run(): void
    {
        $tahun = TahunAjaran::where('nama', '2026/2027')
            ->where('semester', TahunAjaran::SEMESTER_GANJIL)
            ->firstOrFail();

        $mapel = Mapel::pluck('id', 'kode')->all();
        $guru = User::whereIn('username', [
            'guru.kelas1', 'guru.kelas2', 'guru.kelas3',
            'guru.kelas4', 'guru.kelas5', 'guru.kelas6',
            'guru.pai', 'guru.pjok',
        ])->pluck('id', 'username')->all();

        $paiId = User::where('username', 'guru.pai')->firstOrFail()->id;
        $pjokId = User::where('username', 'guru.pjok')->firstOrFail()->id;

        $rombels = Rombel::where('tahun_ajaran_id', $tahun->id)
            ->orderBy('tingkat')
            ->get();

        foreach ($rombels as $rombel) {
            $this->seedRombel($tahun, $rombel, $mapel, $guru, $paiId, $pjokId);
        }
    }

    /**
     * @param  array<string, int>  $mapel
     * @param  array<string, int>  $guru
     */
    private function seedRombel(
        TahunAjaran $tahun,
        Rombel $rombel,
        array $mapel,
        array $guru,
        int $paiId,
        int $pjokId,
    ): void {
        $c = $rombel->tingkat - 1;
        $waliId = $guru["guru.kelas{$rombel->tingkat}"];

        foreach (Jadwal::HARI as $hari) {
            foreach (self::ISTIRAHAT as [$mulai, $selesai]) {
                $this->tulis($tahun, $rombel, $hari, $mulai, $selesai, [
                    'jenis' => 'istirahat',
                    'mapel_id' => null,
                    'kegiatan' => null,
                    'pengajar_user_id' => null,
                ]);
            }
        }

        // Upacara bendera setiap Senin jam pertama.
        $this->tulis($tahun, $rombel, 'senin', self::SLOT[1][0], self::SLOT[1][1], [
            'jenis' => 'custom',
            'mapel_id' => null,
            'kegiatan' => 'Upacara Bendera',
            'pengajar_user_id' => null,
        ]);

        $terpakai = ['senin-1' => true];
        $jadwalMapel = [];

        // PAI oleh guru mapel: Selasa, Kamis, Sabtu; JP berbeda tiap rombel agar tidak bentrok.
        foreach (['selasa', 'kamis', 'sabtu'] as $hari) {
            $jp = $c + 1;
            $terpakai["{$hari}-{$jp}"] = true;
            $jadwalMapel["{$hari}-{$jp}"] = ['PAI', $paiId];
        }

        // PJOK oleh guru mapel: Senin, Rabu, Jumat untuk kelas 1-5;
        // kelas 6 memakai Rabu, Jumat, Sabtu JP1 (Senin JP1 sudah upacara).
        if ($c <= 4) {
            foreach (['senin', 'rabu', 'jumat'] as $hari) {
                $jp = $c + 2;
                $terpakai["{$hari}-{$jp}"] = true;
                $jadwalMapel["{$hari}-{$jp}"] = ['PJOK', $pjokId];
            }
        } else {
            foreach (['rabu', 'jumat', 'sabtu'] as $hari) {
                $jp = 1;
                $terpakai["{$hari}-{$jp}"] = true;
                $jadwalMapel["{$hari}-{$jp}"] = ['PJOK', $pjokId];
            }
        }

        $sisa = $this->targetMapel($rombel->tingkat);
        $urutanKode = array_keys($sisa);
        $sebelumnya = null;
        $perHari = [];

        foreach (Jadwal::HARI as $hari) {
            for ($jp = 1; $jp <= 6; $jp++) {
                $kunci = "{$hari}-{$jp}";

                if (isset($terpakai[$kunci])) {
                    continue;
                }

                $pilih = null;
                $skor = -1;

                foreach ($urutanKode as $kode) {
                    if (($sisa[$kode] ?? 0) <= 0) {
                        continue;
                    }

                    if ($kode === $sebelumnya) {
                        continue;
                    }

                    if (($perHari[$hari][$kode] ?? 0) >= 2) {
                        continue;
                    }

                    $nilai = $sisa[$kode] * 10;

                    if ($nilai > $skor) {
                        $skor = $nilai;
                        $pilih = $kode;
                    }
                }

                if ($pilih === null) {
                    foreach ($urutanKode as $kode) {
                        if (($sisa[$kode] ?? 0) > 0) {
                            $pilih = $kode;
                            break;
                        }
                    }
                }

                $sisa[$pilih]--;
                $sebelumnya = $pilih;
                $perHari[$hari][$pilih] = ($perHari[$hari][$pilih] ?? 0) + 1;
                $jadwalMapel[$kunci] = [$pilih, $waliId];
            }
        }

        foreach ($jadwalMapel as $kunci => [$kode, $pengajarId]) {
            [$hari, $jp] = explode('-', $kunci);
            $jp = (int) $jp;

            $this->tulis($tahun, $rombel, $hari, self::SLOT[$jp][0], self::SLOT[$jp][1], [
                'jenis' => 'mapel',
                'mapel_id' => $mapel[$kode],
                'kegiatan' => null,
                'pengajar_user_id' => $pengajarId,
            ]);
        }
    }

    /**
     * Jumlah JP per mapel yang diampu wali kelas (selain PAI dan PJOK).
     * Total selalu 29 JP, melengkapi 1 upacara + 3 PAI + 3 PJOK = 36 slot.
     *
     * @return array<string, int>
     */
    private function targetMapel(int $tingkat): array
    {
        if ($tingkat <= 2) {
            return ['PP' => 4, 'BIND' => 7, 'MTK' => 7, 'SBDP' => 6, 'MULOK' => 5];
        }

        if ($tingkat <= 4) {
            return ['PP' => 3, 'BIND' => 5, 'MTK' => 5, 'IPAS' => 5, 'SBDP' => 4, 'BING' => 4, 'MULOK' => 3];
        }

        return ['PP' => 3, 'BIND' => 5, 'MTK' => 5, 'IPAS' => 4, 'SBDP' => 3, 'BING' => 3, 'KKA' => 3, 'MULOK' => 3];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function tulis(
        TahunAjaran $tahun,
        Rombel $rombel,
        string $hari,
        string $mulai,
        string $selesai,
        array $data,
    ): void {
        Jadwal::updateOrCreate(
            [
                'tahun_ajaran_id' => $tahun->id,
                'rombel_id' => $rombel->id,
                'hari' => $hari,
                'jam_mulai' => $mulai,
            ],
            array_merge($data, ['jam_selesai' => $selesai])
        );
    }
}
