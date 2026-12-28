<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Absensi;
use App\Models\AbsensiLock;
use App\Models\AbsensiLog;
use App\Models\AbsensiUnlock;
use App\Models\HariLibur;
use App\Models\Pengaturan;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Support\Carbon;

trait AbsensiDasar
{
    public const HARI = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

    private function bolehIsi(User $user, Rombel $rombel): bool
    {
        return $user->role === Peran::GURU_KELAS && (int) $rombel->wali_user_id === (int) $user->id
            && Rombel::tahunAktif()->whereKey($rombel->id)->exists();
    }

    private function bolehKunci(User $user, Rombel $rombel): bool
    {
        return $user->role === Peran::ADMIN;
    }

    private function namaHari(Carbon $tanggal): string
    {
        return self::HARI[$tanggal->dayOfWeekIso - 1];
    }

    private function libur(Carbon $tanggal): bool
    {
        $libur = Pengaturan::current()->hari_libur ?? 'minggu';

        if ($this->namaHari($tanggal) === 'minggu' || $this->namaHari($tanggal) === $libur) {
            return true;
        }

        return HariLibur::whereDate('tanggal', $tanggal->toDateString())->exists();
    }

    private function terkunci(Rombel $rombel, Carbon $tanggal): bool
    {
        $adaBuka = AbsensiUnlock::where('rombel_id', $rombel->id)->whereDate('tanggal', $tanggal)->exists();

        if ($adaBuka) {
            return false;
        }

        if (AbsensiLock::where('rombel_id', $rombel->id)->whereDate('tanggal', $tanggal)->exists()) {
            return true;
        }

        $hariIni = Carbon::today();

        if ($tanggal->lt($hariIni)) {
            return true;
        }

        if ($tanggal->gt($hariIni)) {
            return false;
        }

        $jamPulang = Pengaturan::current()->jam_pulang;

        return $jamPulang && Carbon::now()->format('H:i:s') > $jamPulang;
    }

    private function eksekusiKunci(User $user, int $rombelId, string $tanggal): void
    {
        AbsensiUnlock::where('rombel_id', $rombelId)->whereDate('tanggal', $tanggal)->delete();

        AbsensiLock::firstOrCreate(
            ['rombel_id' => $rombelId, 'tanggal' => $tanggal],
            ['dikunci_oleh' => $user->id]
        );

        AbsensiLog::create([
            'rombel_id' => $rombelId,
            'tanggal' => $tanggal,
            'aksi' => AbsensiLog::DIKUNCI,
            'user_id' => $user->id,
        ]);
    }

    private function eksekusiBuka(User $user, int $rombelId, string $tanggal): void
    {
        AbsensiLock::where('rombel_id', $rombelId)->whereDate('tanggal', $tanggal)->delete();

        AbsensiUnlock::firstOrCreate(
            ['rombel_id' => $rombelId, 'tanggal' => $tanggal],
            ['dibuka_oleh' => $user->id]
        );

        AbsensiLog::create([
            'rombel_id' => $rombelId,
            'tanggal' => $tanggal,
            'aksi' => AbsensiLog::DIBUKA_ADMIN,
            'user_id' => $user->id,
        ]);
    }

    private function catatBuka(Rombel $rombel, Carbon $tanggal, int $userId): void
    {
        $ada = AbsensiLog::where('rombel_id', $rombel->id)
            ->whereDate('tanggal', $tanggal)
            ->where('aksi', AbsensiLog::DIBUKA)
            ->exists();

        if (! $ada) {
            AbsensiLog::create([
                'rombel_id' => $rombel->id,
                'tanggal' => $tanggal->format('Y-m-d'),
                'aksi' => AbsensiLog::DIBUKA,
                'user_id' => $userId,
            ]);
        }
    }

    private function catatTerkunci(Rombel $rombel, Carbon $tanggal): void
    {
        $ada = AbsensiLog::where('rombel_id', $rombel->id)
            ->whereDate('tanggal', $tanggal)
            ->where('aksi', AbsensiLog::TERKUNCI_OTOMATIS)
            ->exists();

        if (! $ada) {
            AbsensiLog::create([
                'rombel_id' => $rombel->id,
                'tanggal' => $tanggal->format('Y-m-d'),
                'aksi' => AbsensiLog::TERKUNCI_OTOMATIS,
                'user_id' => null,
            ]);
        }
    }

    private function rekap(?Rombel $rombel, Carbon $tanggal): array
    {
        $kosong = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0, 'total' => 0, 'perhatian' => collect()];

        if (! $rombel) {
            return $kosong;
        }

        $hitungan = Absensi::where('rombel_id', $rombel->id)
            ->whereMonth('tanggal', $tanggal->month)
            ->whereYear('tanggal', $tanggal->year)
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $alpa = Absensi::where('rombel_id', $rombel->id)
            ->whereMonth('tanggal', $tanggal->month)
            ->whereYear('tanggal', $tanggal->year)
            ->where('status', 'alpa')
            ->selectRaw('siswa_id, COUNT(*) as jumlah')
            ->groupBy('siswa_id')
            ->having('jumlah', '>=', 2)
            ->pluck('jumlah', 'siswa_id');

        $rekap = $kosong;
        foreach (['hadir', 'izin', 'sakit', 'alpa'] as $status) {
            $rekap[$status] = (int) ($hitungan[$status] ?? 0);
            $rekap['total'] += $rekap[$status];
        }

        if ($alpa->isNotEmpty()) {
            $rekap['perhatian'] = Siswa::whereIn('id', $alpa->keys())->orderBy('nama')->get()
                ->map(fn ($anak) => ['siswa' => $anak, 'alpa' => $alpa[$anak->id]]);
        }

        return $rekap;
    }
}
