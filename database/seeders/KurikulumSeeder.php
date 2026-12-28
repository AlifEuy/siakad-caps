<?php

namespace Database\Seeders;

use App\Models\Cp;
use App\Models\Kktp;
use App\Models\Mapel;
use App\Models\Tp;
use Illuminate\Database\Seeder;

class KurikulumSeeder extends Seeder
{
    /**
     * Topik inti per mapel per fase; dipakai untuk menyusun CP, TP, dan KKTP.
     */
    private const TOPIK = [
        'PAI' => [
            'A' => ['mengenal rukun iman dan rukun Islam', 'membiasakan akhlak terpuji dalam kehidupan sehari-hari'],
            'B' => ['memahami makna rukun iman dan rukun Islam', 'menerapkan akhlak terpuji serta saling menghormati'],
            'C' => ['menerapkan ajaran agama dalam kehidupan sehari-hari', 'meneladani sifat mulia para nabi dan rasul'],
        ],
        'PP' => [
            'A' => ['mengenal simbol dan makna sila Pancasila', 'membiasakan sikap gotong royong di lingkungan sekitar'],
            'B' => ['memahami makna sila Pancasila dalam kehidupan bermasyarakat', 'menerapkan sikap musyawarah dan menghargai perbedaan'],
            'C' => ['menerapkan nilai Pancasila dalam kehidupan bernegara', 'menunjukkan sikap tanggung jawab sebagai warga sekolah dan masyarakat'],
        ],
        'BIND' => [
            'A' => ['mengenal huruf, suku kata, dan membaca kata sederhana', 'menyampaikan gagasan sederhana secara lisan dan tulis'],
            'B' => ['membaca dan memahami teks informasional sederhana', 'menulis paragraf sederhana dengan struktur yang runtut'],
            'C' => ['menganalisis informasi dari teks bacaan', 'menyajikan gagasan secara lisan dan tulis dengan runtut'],
        ],
        'MTK' => [
            'A' => ['mengenal bilangan, operasi penjumlahan, dan pengurangan sederhana', 'mengenal bangun datar dan pola bilangan sederhana'],
            'B' => ['melakukan operasi hitung bilangan cacah dan pecahan sederhana', 'menyelesaikan masalah sehari-hari tentang bangun datar dan pengukuran'],
            'C' => ['melakukan operasi hitung bilangan bulat dan pecahan', 'menyelesaikan masalah kontekstual tentang bangun ruang dan data'],
        ],
        'IPAS' => [
            'B' => ['mengidentifikasi ciri dan kebutuhan makhluk hidup', 'mengenal bentuk dan sumber energi di lingkungan sekitar'],
            'C' => ['menganalisis hubungan makhluk hidup dengan lingkungannya', 'menjelaskan sistem organ tubuh manusia serta perubahan wujud dan gaya'],
        ],
        'PJOK' => [
            'A' => ['melakukan gerak dasar lokomotor dan nonlokomotor', 'membiasakan pola hidup sehat dan bersih'],
            'B' => ['mempraktikkan gerak dasar olahraga permainan sederhana', 'menjaga kebugaran jasmani melalui aktivitas teratur'],
            'C' => ['mempraktikkan kombinasi gerak dalam permainan dan atletik', 'menerapkan pola hidup sehat dan sportivitas'],
        ],
        'SBDP' => [
            'A' => ['mengenal warna, bentuk, dan bunyi di lingkungan sekitar', 'mengekspresikan diri melalui gambar dan lagu anak'],
            'B' => ['menggambar dan membuat karya kerajinan sederhana', 'menyanyikan lagu daerah dengan gerak sederhana'],
            'C' => ['merancang karya seni rupa dan kerajinan dari bahan sekitar', 'menampilkan karya musik atau tari secara berkelompok'],
        ],
        'BING' => [
            'B' => ['mengenal kosakata dasar tentang diri dan keluarga', 'menggunakan ungkapan sapaan sederhana dalam bahasa Inggris'],
            'C' => ['memahami kosakata dan instruksi sederhana dalam bahasa Inggris', 'menyusun kalimat sederhana untuk berkomunikasi sehari-hari'],
        ],
        'KKA' => [
            'C' => ['mengenal konsep dasar algoritma dan urutan perintah', 'menggunakan teknologi digital secara bijak untuk menyelesaikan tugas'],
        ],
        'MULOK' => [
            'A' => ['mengenal bahasa dan budaya daerah setempat', 'menyanyikan lagu dan bermain permainan tradisional daerah'],
            'B' => ['menggunakan bahasa daerah dalam percakapan sehari-hari', 'mengenal cerita rakyat dan adat istiadat daerah'],
            'C' => ['mengapresiasi seni dan tradisi daerah setempat', 'menerapkan sikap menjaga kelestarian budaya daerah'],
        ],
    ];

    private const KKTP = [
        'ambang' => 75,
        'perlu_bimbingan' => 'Belum mampu mencapai tujuan pembelajaran dan masih memerlukan bimbingan guru.',
        'cukup' => 'Mampu mencapai tujuan pembelajaran dengan bimbingan dan arahan guru.',
        'baik' => 'Mampu mencapai tujuan pembelajaran secara mandiri dan konsisten.',
        'sangat_baik' => 'Mampu mencapai tujuan pembelajaran secara mandiri, konsisten, serta mampu membantu teman lain.',
    ];

    public function run(): void
    {
        foreach (self::TOPIK as $kode => $fases) {
            $mapel = Mapel::where('kode', $kode)->firstOrFail();

            foreach ($fases as $fase => $topik) {
                Cp::updateOrCreate(
                    ['mapel_id' => $mapel->id, 'fase' => $fase],
                    [
                        'teks' => "Pada akhir Fase {$fase}, peserta didik mampu {$topik[0]} serta {$topik[1]}.",
                    ]
                );

                foreach ($topik as $urutan => $isi) {
                    $tp = Tp::updateOrCreate(
                        [
                            'mapel_id' => $mapel->id,
                            'fase' => $fase,
                            'urutan' => $urutan + 1,
                        ],
                        [
                            'kompetensi' => "Peserta didik mampu {$isi}.",
                            'lingkup_materi' => ucfirst($isi),
                        ]
                    );

                    Kktp::updateOrCreate(['tp_id' => $tp->id], self::KKTP);
                }
            }
        }
    }
}
