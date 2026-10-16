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

    public function handle(Rombel $asal, ?int $tujuanId, array $keputusan, array $catatan, array $ikut, User $admin): void
    {
        $asal->loadMissing('tahunAjaran');
        $sidang = $this->sidang->untukRombel($asal);

        $diproses = collect($sidang['baris'])->filter(fn ($baris) => ($ikut[$baris['siswa']->id] ?? null) == '1');

        $tujuan = $tujuanId ? Rombel::find($tujuanId) : null;

        if ($diproses->contains(fn ($baris) => $this->normalisasi($asal->tingkat, $keputusan[$baris['siswa']->id] ?? $baris['bawaan']) === Kenaikan::NAIK)) {
            if (! $tujuan) {
                throw ValidationException::withMessages(['tujuan' => 'Pilih rombel tujuan untuk siswa yang naik.']);
            }

            if ($tujuan->tingkat !== $asal->tingkat + 1) {
                throw ValidationException::withMessages(['tujuan' => 'Rombel tujuan harus satu tingkat di atas.']);
            }
        }

        DB::transaction(function () use ($asal, $tujuan, $diproses, $keputusan, $catatan, $admin) {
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

                Kenaikan::updateOrCreate(
                    ['siswa_id' => $siswa->id, 'tahun_ajaran_id' => $asal->tahun_ajaran_id],
                    [
                        'rombel_asal_id' => $asal->id,
                        'rombel_tujuan_id' => $kep === Kenaikan::NAIK ? $tujuan?->id : null,
                        'keputusan' => $kep,
                        'catatan' => $teks === '' ? null : $teks,
                        'tp_snapshot' => $baris['takTuntas'],
                        'diputuskan_oleh' => $admin->id,
                    ]
                );

                match ($kep) {
                    Kenaikan::NAIK => $siswa->update(['rombel_id' => $tujuan->id, 'status' => 'aktif']),
                    Kenaikan::TINGGAL => $siswa->update(['status' => 'aktif']),
                    Kenaikan::LULUS => $siswa->update(['rombel_id' => null, 'status' => 'lulus']),
                    Kenaikan::PINDAH => $siswa->update(['rombel_id' => null, 'status' => 'pindah']),
                    Kenaikan::KELUAR => $siswa->update(['rombel_id' => null, 'status' => 'keluar']),
                };
            }

            if ($tujuan) {
                $tujuan->loadMissing('tahunAjaran');
                $ganjilTujuan = $tujuan->tahunAjaran->identitas();
                $aktif = TahunAjaran::aktif();

                if (! $aktif || $aktif->id !== $ganjilTujuan->id) {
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
