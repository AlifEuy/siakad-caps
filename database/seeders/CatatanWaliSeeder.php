<?php

namespace Database\Seeders;

use App\Models\CatatanWali;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class CatatanWaliSeeder extends Seeder
{
    private const VARIASI = [
        'Ananda menunjukkan semangat belajar yang baik dan aktif dalam kegiatan sekolah. Pertahankan prestasinya.',
        'Ananda rajin dan bertanggung jawab dalam menyelesaikan tugas. Tingkatkan kepercayaan diri saat presentasi.',
        'Ananda memiliki sikap sopan dan mudah bergaul dengan teman. Dorong terus kemandirian belajarnya.',
        'Ananda menunjukkan kemajuan yang baik dalam memahami materi. Perbanyak latihan membaca dan berhitung.',
        'Ananda aktif dalam kegiatan kelompok dan senang membantu teman. Jaga konsistensi belajarnya.',
        'Ananda disiplin mengikuti pembelajaran dan memiliki rasa ingin tahu yang tinggi. Pertahankan sikap positif ini.',
    ];

    public function run(): void
    {
        $tahun = TahunAjaran::where('nama', '2026/2027')
            ->where('semester', TahunAjaran::SEMESTER_GENAP)
            ->firstOrFail();

        $rombels = Rombel::where('tahun_ajaran_id', $tahun->identitas()->id)
            ->orderBy('tingkat')
            ->get();

        foreach ($rombels as $rombel) {
            $siswa = Siswa::where('rombel_id', $rombel->id)
                ->aktif()
                ->orderBy('nis')
                ->get();

            foreach ($siswa as $indeks => $anak) {
                CatatanWali::updateOrCreate(
                    [
                        'siswa_id' => $anak->id,
                        'tahun_ajaran_id' => $tahun->id,
                    ],
                    [
                        'teks' => self::VARIASI[(($rombel->tingkat - 1) * 15 + $indeks) % count(self::VARIASI)],
                    ]
                );
            }
        }
    }
}
