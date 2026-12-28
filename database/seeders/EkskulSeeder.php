<?php

namespace Database\Seeders;

use App\Models\Ekskul;
use App\Models\NilaiEkskul;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;

class EkskulSeeder extends Seeder
{
    private const PREDIKAT = ['Sangat Baik', 'Baik', 'Baik', 'Sangat Baik', 'Baik', 'Cukup'];

    public function run(): void
    {
        $tahun = TahunAjaran::where('nama', '2026/2027')
            ->where('semester', TahunAjaran::SEMESTER_GENAP)
            ->firstOrFail();

        $pai = User::where('username', 'guru.pai')->firstOrFail();
        $pjok = User::where('username', 'guru.pjok')->firstOrFail();

        $ekskuls = [
            ['nama' => 'Pramuka', 'jenis' => Ekskul::WAJIB, 'pembina_user_id' => null],
            ['nama' => 'Futsal', 'jenis' => Ekskul::PILIHAN, 'pembina_user_id' => $pjok->id],
            ['nama' => 'Tahfiz', 'jenis' => Ekskul::PILIHAN, 'pembina_user_id' => $pai->id],
        ];

        $tersimpan = [];

        foreach ($ekskuls as $row) {
            $tersimpan[] = Ekskul::updateOrCreate(
                ['nama' => $row['nama']],
                [
                    'jenis' => $row['jenis'],
                    'pembina_user_id' => $row['pembina_user_id'],
                ]
            );
        }

        $rombels = Rombel::where('tahun_ajaran_id', $tahun->identitas()->id)
            ->orderBy('tingkat')
            ->get();
        $semuaSiswaIds = Siswa::whereIn('rombel_id', $rombels->pluck('id'))
            ->aktif()
            ->pluck('id')
            ->all();

        foreach ($tersimpan as $ekskul) {
            $pesertaIds = [];

            foreach ($rombels as $rombel) {
                $siswaIds = Siswa::where('rombel_id', $rombel->id)
                    ->aktif()
                    ->orderBy('nis')
                    ->pluck('id')
                    ->all();

                foreach ($siswaIds as $indeks => $siswaId) {
                    $ikut = $ekskul->jenis === Ekskul::WAJIB
                        || ($ekskul->nama === 'Futsal' && $indeks % 2 === 0)
                        || ($ekskul->nama === 'Tahfiz' && $indeks % 2 === 1);

                    if (! $ikut) {
                        continue;
                    }

                    $pesertaIds[] = $siswaId;
                    $predikat = self::PREDIKAT[($indeks + $ekskul->id) % count(self::PREDIKAT)];
                    $kualitas = match ($predikat) {
                        'Sangat Baik' => 'sangat baik',
                        'Baik' => 'baik',
                        default => 'cukup',
                    };

                    NilaiEkskul::updateOrCreate(
                        [
                            'ekskul_id' => $ekskul->id,
                            'siswa_id' => $siswaId,
                            'tahun_ajaran_id' => $tahun->id,
                        ],
                        [
                            'predikat' => $predikat,
                            'deskripsi' => "Menunjukkan sikap dan keterampilan yang {$kualitas} dalam kegiatan {$ekskul->nama}.",
                        ]
                    );
                }
            }

            NilaiEkskul::where('ekskul_id', $ekskul->id)
                ->where('tahun_ajaran_id', $tahun->id)
                ->whereIn('siswa_id', $semuaSiswaIds)
                ->whereNotIn('siswa_id', $pesertaIds)
                ->delete();
        }
    }
}
