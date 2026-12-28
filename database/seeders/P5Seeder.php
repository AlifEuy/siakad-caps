<?php

namespace Database\Seeders;

use App\Models\NilaiP5;
use App\Models\ProjekP5;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class P5Seeder extends Seeder
{
    private const PREDIKAT = [
        'BSH', 'SAB', 'BSH', 'SB', 'SAB', 'BSH', 'MB', 'BSH', 'SB', 'SAB', 'BSH', 'BSH', 'SAB',
    ];

    private const DESKRIPSI = [
        'MB' => 'Mulai menunjukkan minat dan kemauan mengikuti kegiatan projek dengan bimbingan guru.',
        'SB' => 'Mulai berkembang dalam berkontribusi dan menyelesaikan tugas projek.',
        'BSH' => 'Berkembang sesuai harapan dalam bekerja sama dan menyelesaikan tugas projek.',
        'SAB' => 'Sangat berkembang dan mampu memimpin serta membantu teman dalam kegiatan projek.',
    ];

    public function run(): void
    {
        $tahun = TahunAjaran::where('nama', '2026/2027')
            ->where('semester', TahunAjaran::SEMESTER_GENAP)
            ->firstOrFail();

        $data = [
            [
                'tema' => 'gaya_hidup_berkelanjutan',
                'judul' => 'Bank Sampah Sekolah',
                'deskripsi' => 'Siswa memilah sampah, membuat kompos, dan mempromosikan gaya hidup berkelanjutan di lingkungan sekolah.',
            ],
            [
                'tema' => 'kearifan_lokal',
                'judul' => 'Permainan Tradisional Nusantara',
                'deskripsi' => 'Siswa menggali, mempraktikkan, dan mendokumentasikan permainan tradisional khas daerahnya.',
            ],
        ];

        $projeks = [];

        foreach ($data as $row) {
            $projeks[] = ProjekP5::updateOrCreate(
                [
                    'tahun_ajaran_id' => $tahun->id,
                    'judul' => $row['judul'],
                ],
                [
                    'tema' => $row['tema'],
                    'deskripsi' => $row['deskripsi'],
                    'pembina_user_id' => null,
                ]
            );
        }

        $rombels = Rombel::where('tahun_ajaran_id', $tahun->identitas()->id)
            ->orderBy('tingkat')
            ->get();

        foreach ($projeks as $projek) {
            foreach ($rombels as $rombel) {
                $siswaIds = Siswa::where('rombel_id', $rombel->id)
                    ->aktif()
                    ->orderBy('nis')
                    ->pluck('id')
                    ->all();

                foreach ($siswaIds as $indeks => $siswaId) {
                    $predikat = self::PREDIKAT[($indeks + $projek->id) % count(self::PREDIKAT)];

                    NilaiP5::updateOrCreate(
                        [
                            'projek_id' => $projek->id,
                            'siswa_id' => $siswaId,
                        ],
                        [
                            'predikat' => $predikat,
                            'deskripsi' => self::DESKRIPSI[$predikat],
                        ]
                    );
                }
            }
        }
    }
}
