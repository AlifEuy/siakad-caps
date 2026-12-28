<?php

namespace Database\Seeders;

use App\Actions\Nilai\SimpanNilai;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tp;
use Illuminate\Database\Seeder;

class NilaiSeeder extends Seeder
{
    private const KELAS_TANPA_NILAI = 6;

    private const KODE_MAPEL_TANPA_NILAI = 'MTK';

    /**
     * Hanya di kelas 6, 2 siswa (NIS terakhir) sengaja dikosongkan nilainya
     * pada satu mapel saja agar bisa dipraktikkan input nilai; mapel lain
     * dan rombel lainnya dinilai lengkap.
     */
    public function run(): void
    {
        $tahun = TahunAjaran::where('nama', '2026/2027')
            ->where('semester', TahunAjaran::SEMESTER_GENAP)
            ->firstOrFail();

        $rombels = Rombel::where('tahun_ajaran_id', $tahun->identitas()->id)
            ->orderBy('tingkat')
            ->get();

        foreach ($rombels as $rombel) {
            $siswaIds = Siswa::where('rombel_id', $rombel->id)
                ->aktif()
                ->orderBy('nis')
                ->pluck('id')
                ->all();

            $fase = Tp::faseUntukTingkat($rombel->tingkat);

            $mapels = Mapel::where('tingkat_dari', '<=', $rombel->tingkat)
                ->where('tingkat_sampai', '>=', $rombel->tingkat)
                ->orderBy('kode')
                ->get();

            foreach ($mapels as $mapel) {
                $lewatiSiswa = $rombel->tingkat === self::KELAS_TANPA_NILAI
                    && $mapel->kode === self::KODE_MAPEL_TANPA_NILAI;

                $diisi = $lewatiSiswa
                    ? array_slice($siswaIds, 0, max(0, count($siswaIds) - 2))
                    : $siswaIds;
                $dilewati = $lewatiSiswa
                    ? array_values(array_diff($siswaIds, $diisi))
                    : [];

                $tps = Tp::with('kktp')
                    ->where('mapel_id', $mapel->id)
                    ->where('fase', $fase)
                    ->orderBy('urutan')
                    ->get();

                if ($dilewati !== []) {
                    Nilai::whereIn('siswa_id', $dilewati)
                        ->whereIn('tp_id', $tps->pluck('id'))
                        ->where('tahun_ajaran_id', $tahun->id)
                        ->delete();
                }

                foreach ($tps as $tp) {
                    $kktp = $tp->kktp;
                    $rubrik = $kktp->only([
                        'perlu_bimbingan', 'cukup', 'baik', 'sangat_baik',
                    ]);

                    foreach ($diisi as $indeks => $siswaId) {
                        $sumatif = 78 + (($indeks * 7 + $tp->urutan * 5 + $mapel->id * 3 + $rombel->tingkat * 2) % 19);
                        $formatif = min(100, max(65, $sumatif - 3 + (($indeks + $tp->urutan) % 6)));

                        Nilai::updateOrCreate(
                            [
                                'tp_id' => $tp->id,
                                'siswa_id' => $siswaId,
                                'tahun_ajaran_id' => $tahun->id,
                            ],
                            [
                                'formatif' => $formatif,
                                'sumatif' => $sumatif,
                                'deskripsi' => SimpanNilai::rubrikUntuk($sumatif, $kktp->ambang, $rubrik),
                            ]
                        );
                    }
                }
            }
        }
    }
}
