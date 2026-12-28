<?php

namespace App\Actions\Kenaikan;

use App\Actions\Rapor\SimpanArsipRapor;
use App\Models\ArsipRapor;
use App\Models\FinalisasiRapor;
use App\Models\Kenaikan;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Queries\KenaikanSidang;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EksekusiKenaikan
{
    public function __construct(private KenaikanSidang $sidang, private SimpanArsipRapor $arsip) {}

    public function handle(Rombel $asal, array $tujuan, array $keputusan, array $catatan, array $ikut, User $admin): void
    {
        $asal->loadMissing('tahunAjaran');
        $sidang = $this->sidang->untukRombel($asal);

        $diproses = collect($sidang['baris'])->filter(fn ($baris) => ($ikut[$baris['siswa']->id] ?? null) == '1');

        $aktif = TahunAjaran::aktif();

        if ($aktif === null || $aktif->semester !== TahunAjaran::SEMESTER_GENAP || $aktif->nama !== $asal->tahunAjaran->nama) {
            throw ValidationException::withMessages(['semester' => 'Naik kelas hanya dari semester Genap. Naik semester dulu.']);
        }

        $identitas = $asal->tahunAjaran->identitas();
        $parts = explode('/', $identitas->nama);
        $nextNama = count($parts) === 2 ? ((int) $parts[0] + 1).'/'.((int) $parts[1] + 1) : null;
        $tujuanTahun = $nextNama ? TahunAjaran::ganjil()->where('nama', $nextNama)->first() : null;

        if ($tujuanTahun === null) {
            throw ValidationException::withMessages(['tahun' => "Buat tahun ajaran {$nextNama} Ganjil dulu sebelum eksekusi."]);
        }

        $jumlahDipilih = collect($ikut)->filter(fn ($nilai) => $nilai == '1')->count();
        if ($diproses->isEmpty() || $diproses->count() !== $jumlahDipilih) {
            throw ValidationException::withMessages(['ikut' => 'Pilihan siswa sudah tidak sesuai dengan rombel ini. Muat ulang sidang dan pilih siswa yang masih aktif.']);
        }

        DB::transaction(function () use ($asal, $identitas, $tujuanTahun, $diproses, $keputusan, $catatan, $admin, $tujuan, $aktif) {
            $finalisasi = FinalisasiRapor::where('rombel_id', $asal->id)->where('tahun_ajaran_id', $aktif->id)->first();
            if ($finalisasi) {
                $this->arsip->handle($finalisasi);
            }
            foreach ($diproses as $baris) {
                $siswa = $baris['siswa'];
                $kep = $this->normalisasi($asal->tingkat, $keputusan[$siswa->id] ?? $baris['bawaan']);
                $teks = trim((string) ($catatan[$siswa->id] ?? $baris['catatan'] ?? ''));

                if (! in_array($kep, Kenaikan::KEPUTUSAN, true)) {
                    throw ValidationException::withMessages(["keputusan.{$siswa->id}" => 'Keputusan tidak valid.']);
                }

                if ($kep === Kenaikan::LULUS && $asal->tingkat < 6) {
                    throw ValidationException::withMessages(["keputusan.{$siswa->id}" => 'Kelulusan hanya untuk siswa kelas 6.']);
                }

                if ($baris['rekomendasi'] === Kenaikan::MERAH && $teks === '') {
                    throw ValidationException::withMessages(["catatan.{$siswa->id}" => 'Kasus merah wajib dilengkapi catatan musyawarah.']);
                }

                $targetId = $kep !== Kenaikan::LULUS && isset($tujuan[$siswa->id]) && $tujuan[$siswa->id] !== ''
                    ? (int) $tujuan[$siswa->id] : null;

                if ($kep === Kenaikan::NAIK) {
                    if ($targetId === null) {
                        throw ValidationException::withMessages(["tujuan.{$siswa->id}" => 'Pilih rombel tujuan untuk siswa yang naik.']);
                    }

                    $target = Rombel::find($targetId);

                    if (! $target || $target->tingkat !== $asal->tingkat + 1 || $target->tahun_ajaran_id !== $tujuanTahun->id) {
                        throw ValidationException::withMessages(["tujuan.{$siswa->id}" => 'Rombel tujuan harus satu tingkat di atas pada tahun ajaran berikutnya.']);
                    }
                } elseif ($kep === Kenaikan::TINGGAL) {
                    if ($targetId === null) {
                        throw ValidationException::withMessages(["tujuan.{$siswa->id}" => 'Pilih rombel tujuan untuk siswa yang tinggal kelas pada tahun ajaran berikutnya.']);
                    }

                    $target = Rombel::find($targetId);

                    if (! $target || $target->tingkat !== $asal->tingkat || $target->tahun_ajaran_id !== $tujuanTahun->id) {
                        throw ValidationException::withMessages(["tujuan.{$siswa->id}" => 'Rombel tujuan (tinggal) harus setingkat pada tahun ajaran berikutnya.']);
                    }
                }

                Kenaikan::updateOrCreate(
                    ['siswa_id' => $siswa->id, 'tahun_ajaran_id' => $identitas->id],
                    [
                        'rombel_asal_id' => $asal->id,
                        'rombel_tujuan_id' => $targetId,
                        'keputusan' => $kep,
                        'catatan' => $teks === '' ? null : $teks,
                        'tp_snapshot' => $baris['takTuntas'],
                        'diputuskan_oleh' => $admin->id,
                    ]
                );

                $arsip = $finalisasi ? ArsipRapor::where('finalisasi_rapor_id', $finalisasi->id)->where('siswa_id', $siswa->id)->first() : null;
                if ($arsip) {
                    $laporan = $arsip->data;
                    $laporan['keputusan'] = match ($kep) {
                        Kenaikan::NAIK => 'Naik ke kelas '.$target->nama,
                        Kenaikan::TINGGAL => 'Tinggal di kelas '.$target->nama,
                        Kenaikan::LULUS => 'Lulus',
                    };
                    $arsip->update(['data' => $laporan]);
                }

                match ($kep) {
                    Kenaikan::NAIK => $siswa->update(['rombel_id' => $targetId, 'status' => 'aktif']),
                    Kenaikan::TINGGAL => $siswa->update(['rombel_id' => $targetId, 'status' => 'aktif']),
                    Kenaikan::LULUS => $siswa->update(['rombel_id' => null, 'status' => 'lulus']),
                };

                $siswa->refresh()->loadMissing('orangTua')->orangTua?->sinkronkanStatusOrtu();
            }

        });
    }

    private function normalisasi(int $tingkat, string $keputusan): string
    {
        if ($tingkat >= 6 && $keputusan === Kenaikan::NAIK) {
            return Kenaikan::LULUS;
        }

        return $keputusan;
    }
}
