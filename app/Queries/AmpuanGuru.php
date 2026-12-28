<?php

namespace App\Queries;

use App\Models\Ekskul;
use App\Models\Jadwal;
use App\Models\ProjekP5;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Database\Eloquent\Collection;

/**
 * Satu-satunya sumber kebenaran "siapa mengampu apa".
 *
 * Aturan: pengajar tiap pasangan (rombel, mapel) dibaca dari
 * jadwal jenis mapel. Wali kelas menginput mapel yang pengajarnya
 * dirinya sendiri; guru mapel menginput pasangannya di jadwal.
 * Jika (rombel, mapel) belum ada pengajar di jadwal, wali rombel
 * bertindak sebagai cadangan.
 */
class AmpuanGuru
{
    /** Id mapel yang diajar user. */
    public function mapelIds(User $user): array
    {
        return Jadwal::tahunAktif()->diajarOleh($user->id)
            ->distinct()
            ->pluck('mapel_id')
            ->filter()
            ->values()
            ->all();
    }

    /** Id rombel tempat user boleh menginput nilai mapel tertentu. */
    public function rombelIds(User $user, int $mapelId): array
    {
        $langsung = Jadwal::tahunAktif()->diajarOleh($user->id)
            ->where('mapel_id', $mapelId)
            ->distinct()
            ->pluck('rombel_id')
            ->values()
            ->all();

        if ($user->role !== Peran::GURU_KELAS) {
            return $langsung;
        }

        $tabelJadwal = (new Jadwal)->getTable();
        $tabelRombel = (new Rombel)->getTable();

        $cadangan = Rombel::tahunAktif()->where('wali_user_id', $user->id)
            ->when($langsung !== [], fn ($query) => $query->whereKeyNot($langsung))
            ->whereNotExists(function ($query) use ($tabelJadwal, $tabelRombel, $mapelId) {
                $query->selectRaw('1')
                    ->from($tabelJadwal)
                    ->whereColumn("{$tabelJadwal}.rombel_id", "{$tabelRombel}.id")
                    ->where("{$tabelJadwal}.jenis", 'mapel')
                    ->where("{$tabelJadwal}.mapel_id", $mapelId)
                    ->whereNotNull("{$tabelJadwal}.pengajar_user_id");
            })
            ->pluck('id')
            ->all();

        return array_values(array_unique([...$langsung, ...$cadangan]));
    }

    public function bolehInput(User $user, int $mapelId, int $rombelId): bool
    {
        return in_array($rombelId, $this->rombelIds($user, $mapelId), true);
    }

    /** Projek P5 yang boleh dinilai user (tahun ajaran aktif). */
    public function projekIds(User $user): array
    {
        $aktif = TahunAjaran::aktif();

        if (! $aktif) {
            return [];
        }

        $query = ProjekP5::where('tahun_ajaran_id', $aktif->id);

        if ($user->role === Peran::GURU_MAPEL) {
            $query->where('pembina_user_id', $user->id);
        } elseif ($user->role === Peran::GURU_KELAS && Rombel::tahunAktif()->where('wali_user_id', $user->id)->exists()) {
            $query->whereNull('pembina_user_id');
        } else {
            return [];
        }

        return $query->pluck('id')->all();
    }

    /** Rombel yang boleh dinilai user untuk satu projek. */
    public function rombelP5Ids(User $user, int $projekId): array
    {
        $projek = ProjekP5::with('tahunAjaran')->find($projekId);

        if (! $projek || $projek->tahun_ajaran_id !== TahunAjaran::aktif()?->id) {
            return [];
        }

        // Projek punya pembina → hanya pembina yang input, lintas rombel.
        if ($projek->pembina_user_id !== null) {
            if ($projek->pembina_user_id === $user->id) {
                return Rombel::whereHas('tahunAjaran', fn ($query) => $query->where('nama', $projek->tahunAjaran->nama))
                    ->orderByDesc('id')
                    ->pluck('id')
                    ->all();
            }

            return [];
        }

        // Projek tanpa pembina → fallback wali kelas (rombelnya sendiri).
        if ($user->role === Peran::GURU_KELAS) {
            return Rombel::whereHas('tahunAjaran', fn ($query) => $query->where('nama', $projek->tahunAjaran->nama))
                ->where('wali_user_id', $user->id)
                ->orderByDesc('id')
                ->pluck('id')
                ->all();
        }

        return [];
    }

    public function bolehInputP5(User $user, int $projekId, int $rombelId): bool
    {
        return in_array($rombelId, $this->rombelP5Ids($user, $projekId), true);
    }

    /** Ekskul yang boleh dinilai user. (Opsi C: pembina jika ada, fallback wali jika tanpa pembina.) */
    public function ekskulIds(User $user): array
    {
        if ($user->role === Peran::GURU_KELAS && Rombel::tahunAktif()->where('wali_user_id', $user->id)->exists()) {
            return Ekskul::whereNull('pembina_user_id')->orderBy('nama')->pluck('id')->all();
        }

        return Ekskul::where('pembina_user_id', $user->id)->orderBy('nama')->pluck('id')->all();
    }

    /** Rombel yang boleh dinilai user untuk satu ekskul. */
    public function rombelEkskulIds(User $user, int $ekskulId): array
    {
        $ekskul = Ekskul::find($ekskulId);

        if (! $ekskul) {
            return [];
        }

        // Ekskul punya pembina → hanya pembina yang input, lintas rombel.
        if ($ekskul->pembina_user_id !== null) {
            if ($ekskul->pembina_user_id === $user->id) {
                return Rombel::with('tahunAjaran')->tahunAktif()->orderByDesc('id')->pluck('id')->all();
            }

            return [];
        }

        // Ekskul tanpa pembina → fallback wali kelas (rombelnya sendiri).
        if ($user->role === Peran::GURU_KELAS) {
            return Rombel::tahunAktif()->where('wali_user_id', $user->id)->orderByDesc('id')->pluck('id')->all();
        }

        return [];
    }

    public function bolehInputEkskul(User $user, int $ekskulId, int $rombelId): bool
    {
        return in_array($rombelId, $this->rombelEkskulIds($user, $ekskulId), true);
    }

    /** Catatan wali hanya oleh wali rombel bersangkutan. */
    public function bolehCatatan(User $user, int $rombelId): bool
    {
        return $user->role === Peran::GURU_KELAS
            && Rombel::tahunAktif()->where('id', $rombelId)->where('wali_user_id', $user->id)->exists();
    }

    /** Rapor rombel hanya oleh wali rombel bersangkutan. */
    public function bolehRapor(User $user, int $rombelId): bool
    {
        return $this->bolehCatatan($user, $rombelId);
    }

    /** Rombel yang boleh dikelola rapornya (wali) atau dipantau (admin). */
    public function rombelRaporIds(User $user): array
    {
        if ($user->role === Peran::ADMIN) {
            return Rombel::orderByDesc('id')->pluck('id')->all();
        }

        if ($user->role === Peran::GURU_KELAS) {
            return Rombel::tahunAktif()->where('wali_user_id', $user->id)->orderByDesc('id')->pluck('id')->all();
        }

        return [];
    }

    /** Id siswa yang menjadi anak dari akun orang tua. */
    public function anakIds(User $user): array
    {
        return Siswa::where('ortu_user_id', $user->id)->pluck('id')->all();
    }

    /** Anak aktif portal: pilihan yang diminta (harus milik sendiri) atau anak pertama. */
    public function anakAktif(User $user, ?int $diminta): ?Siswa
    {
        $anak = Siswa::with('rombel.tahunAjaran', 'rombel.wali')
            ->where('ortu_user_id', $user->id)
            ->orderBy('nama')
            ->get();

        if ($diminta && ! $anak->contains('id', $diminta)) {
            abort(404);
        }

        $namaTahun = TahunAjaran::aktif()?->nama;

        return $diminta ? $anak->firstWhere('id', $diminta)
            : ($anak->first(fn (Siswa $siswa) => $siswa->status === Siswa::AKTIF
                && $namaTahun !== null && $siswa->rombel?->tahunAjaran->nama === $namaTahun) ?? $anak->first());
    }

    /** Rombel tahun berjalan untuk dropdown admin (plus pilihan yang diminta agar arsip tetap terbuka). */
    public function rombelAktifIds(?int $diminta): ?array
    {
        return $this->rombelTahunIds($diminta);
    }

    /** Rombel satu tahun ajaran (nama) untuk dropdown admin. */
    public function rombelTahunIds(?int $diminta, ?string $namaTahun = null): ?array
    {
        $namaTahun ??= TahunAjaran::aktif()?->nama;

        if (! $namaTahun) {
            return null;
        }

        $ids = Rombel::whereHas('tahunAjaran', fn ($query) => $query->where('nama', $namaTahun))->pluck('id')->all();

        if ($diminta && ! in_array($diminta, $ids, true) && Rombel::whereKey($diminta)->exists()) {
            $ids[] = $diminta;
        }

        return $ids;
    }

    /** Guru layak menjadi wali rombel: aktif, belum wali di tahun itu, bukan yang diganti. */
    public function calonWali(Rombel $rombel, int $kecualiId): Collection
    {
        $terisi = Rombel::where('tahun_ajaran_id', $rombel->tahun_ajaran_id)
            ->where('id', '!=', $rombel->id)
            ->pluck('wali_user_id')
            ->push($kecualiId)
            ->all();

        return User::where('role', Peran::GURU_KELAS)
            ->where('is_active', true)
            ->whereNotIn('id', $terisi)
            ->orderBy('name')
            ->get();
    }

    /** Id mapel yang dijadwalkan di satu rombel (sumber baris nilai rapor). */
    public function mapelRombelIds(int $rombelId): array
    {
        return Jadwal::where('rombel_id', $rombelId)
            ->where('jenis', 'mapel')
            ->whereNotNull('mapel_id')
            ->distinct()
            ->pluck('mapel_id')
            ->values()
            ->all();
    }

    /** Kelola TP/KKTP dibatasi per mapel (TP tidak terikat rombel). */
    public function bolehKelolaTp(User $user, int $mapelId): bool
    {
        if (in_array($mapelId, $this->mapelIds($user), true)) {
            return true;
        }

        $tabelJadwal = (new Jadwal)->getTable();

        return $user->role === Peran::GURU_KELAS
            && Rombel::tahunAktif()->where('wali_user_id', $user->id)->exists()
            && ! Jadwal::tahunAktif()->where("{$tabelJadwal}.jenis", 'mapel')
                ->where("{$tabelJadwal}.mapel_id", $mapelId)
                ->whereNotNull("{$tabelJadwal}.pengajar_user_id")
                ->exists();
    }
}
