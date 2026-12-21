<?php

namespace App\Actions\Kenaikan;

use App\Models\Kenaikan;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Queries\KenaikanSidang;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EksekusiKenaikan
{
    public function __construct(private KenaikanSidang $sidang) {}

    public function handle(Rombel $asal, array $tujuan, array $keputusan, array $catatan, array $ikut, User $admin): void
    {
        $asal->loadMissing('tahunAjaran');
        $sidang = $this->sidang->untukRombel($asal);

        $diproses = collect($sidang['baris'])->filter(fn ($baris) => ($ikut[$baris['siswa']->id] ?? null) == '1');

        $aktif = TahunAjaran::aktif();

        if ($aktif === null || $aktif->semester !== TahunAjaran::SEMESTER_GENAP) {
            throw ValidationException::withMessages(['semester' => 'Naik kelas hanya dari semester Genap. Naik semester dulu.']);
        }

        $identitas = $asal->tahunAjaran->identitas();
        $parts = explode('/', $identitas->nama);
        $nextNama = count($parts) === 2 ? ((int) $parts[0] + 1).'/'.((int) $parts[1] + 1) : null;
        $tujuanTahun = $nextNama ? TahunAjaran::ganjil()->where('nama', $nextNama)->first() : null;

        if ($tujuanTahun === null) {
            throw ValidationException::withMessages(['tahun' => "Buat tahun ajaran {$nextNama} Ganjil dulu sebelum eksekusi."]);
        }

        if ($diproses->contains(fn ($baris) => $this->normalisasi($asal->tingkat, $keputusan[$baris['siswa']->id] ?? $baris['bawaan']) === Kenaikan::NAIK)) {
            // tujuan opsional per siswa; validasi dilakukan per baris
        }

        DB::transaction(function () use ($asal, $tujuanTahun, $diproses, $keputusan, $catatan, $admin, $tujuan) {
            foreach ($diproses as $baris) {
                $siswa = $baris['siswa'];
                $kep = $this->normalisasi($asal->tingkat, $keputusan[$siswa->id] ?? $baris['bawaan']);
                $teks = trim((string) ($catatan[$siswa->id] ?? $baris['catatan'] ?? ''));

                if (! in_array($kep, Kenaikan::KEPUTUSAN, true)) {
                    throw ValidationException::withMessages(["keputusan.{$siswa->id}" => 'Keputusan tidak valid.']);
                }

                if ($baris['rekomendasi'] === Kenaikan::MERAH && $teks === '') {
                    throw ValidationException::withMessages(["catatan.{$siswa->id}" => 'Kasus merah wajib dilengkapi catatan musyawarah.']);
                }

                $targetId = isset($tujuan[$siswa->id]) && $tujuan[$siswa->id] !== '' ? (int) $tujuan[$siswa->id] : null;

                if ($kep === Kenaikan::NAIK) {
                    if ($targetId === null) {
                        throw ValidationException::withMessages(["tujuan.{$siswa->id}" => 'Pilih rombel tujuan untuk siswa yang naik.']);
                    }

                    $target = Rombel::find($targetId);

                    if (! $target || $target->tingkat !== $asal->tingkat + 1 || $target->tahun_ajaran_id !== $tujuanTahun->id) {
                        throw ValidationException::withMessages(["tujuan.{$siswa->id}" => 'Rombel tujuan harus satu tingkat di atas pada tahun ajaran berikutnya.']);
                    }
                } elseif ($kep === Kenaikan::TINGGAL) {
                    if ($targetId !== null) {
                        $target = Rombel::find($targetId);

                        if (! $target || $target->tingkat !== $asal->tingkat || $target->tahun_ajaran_id !== $tujuanTahun->id) {
                            throw ValidationException::withMessages(["tujuan.{$siswa->id}" => 'Rombel tujuan (tinggal) harus same-grade pada tahun ajaran berikutnya.']);
                        }
                    }
                }

                Kenaikan::updateOrCreate(
                    ['siswa_id' => $siswa->id, 'tahun_ajaran_id' => $asal->tahun_ajaran_id],
                    [
                        'rombel_asal_id' => $asal->id,
                        'rombel_tujuan_id' => $targetId,
                        'keputusan' => $kep,
                        'catatan' => $teks === '' ? null : $teks,
                        'tp_snapshot' => $baris['takTuntas'],
                        'diputuskan_oleh' => $admin->id,
                    ]
                );

                match ($kep) {
                    Kenaikan::NAIK => $siswa->update(['rombel_id' => $targetId, 'status' => 'aktif']),
                    Kenaikan::TINGGAL => $siswa->update(['rombel_id' => $targetId ?? $siswa->rombel_id, 'status' => 'aktif']),
                    Kenaikan::LULUS => $siswa->update(['rombel_id' => null, 'status' => 'lulus']),
                };

                $siswa->refresh()->orangTua?->sinkronkanStatusOrtu();
            }

            if ($tujuanTahun) {
                $ganjilTujuan = $tujuanTahun;
                $aktifNow = TahunAjaran::aktif();

                if (! $aktifNow || $aktifNow->id !== $ganjilTujuan->id) {
                    TahunAjaran::switchActiveTo($ganjilTujuan);
                }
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
