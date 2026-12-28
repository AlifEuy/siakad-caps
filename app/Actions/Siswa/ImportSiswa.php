<?php

namespace App\Actions\Siswa;

use App\Imports\LembarSiswa;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ImportSiswa
{
    public const KOLOM = ['nis', 'nisn', 'nama', 'jk', 'tanggal_lahir', 'alamat', 'rombel', 'ortu_username', 'ortu_nama'];

    /**
     * @return array{dibuat: int, gagal: list<array{baris: int, nama: string, alasan: string}>, kredensial: list<array{nama: string, username: string, sandi: string}>}
     */
    public function handle(string $path, int $tahunId): array
    {
        if (function_exists('set_time_limit')) {
            @set_time_limit(300);
        }

        $impor = new LembarSiswa;
        Excel::import($impor, $path);
        $lembar = $impor->baris;
        array_shift($lembar);

        $tahun = TahunAjaran::findOrFail($tahunId);
        $tahunMasuk = (int) explode('/', $tahun->nama)[0];
        $rombel = Rombel::where('tahun_ajaran_id', $tahunId)->pluck('id', 'nama')->all();

        $nisAda = Siswa::pluck('nis')->flip()->all();
        $nisnAda = Siswa::whereNotNull('nisn')->pluck('nisn')->flip()->all();
        $semuaUsername = User::pluck('username')->flip()->all();
        $ortuPerUsername = User::where('role', Peran::ORANG_TUA)->pluck('id', 'username')->all();
        $urutanNis = Siswa::where('nis', 'like', $tahunMasuk.'%')->count() + 1;
        $bcryptRounds = min((int) config('hashing.bcrypt.rounds', 12), 10);

        $dibuat = 0;
        $gagal = [];
        $kredensial = [];
        $ortuLamaDipakai = [];

        DB::transaction(function () use (
            $lembar,
            $tahunMasuk,
            $rombel,
            &$nisAda,
            &$nisnAda,
            &$semuaUsername,
            &$ortuPerUsername,
            &$urutanNis,
            $bcryptRounds,
            &$dibuat,
            &$gagal,
            &$kredensial,
            &$ortuLamaDipakai,
        ) {
            foreach (array_values($lembar) as $indeks => $kolom) {
                $baris = $indeks + 2;
                $data = array_combine(self::KOLOM, array_pad(array_slice($kolom, 0, count(self::KOLOM)), count(self::KOLOM), null));
                $data = array_map(fn ($v) => is_string($v) ? trim($v) : $v, $data);
                $nama = (string) ($data['nama'] ?? '');

                if ($this->barisKosong($data)) {
                    continue;
                }

                $tanggalLahir = $this->tanggal($data['tanggal_lahir'] ?? null);
                $alasan = $this->validasiBaris($data, $tanggalLahir, $rombel, $nisAda, $nisnAda, $ortuPerUsername);

                if ($alasan !== null) {
                    $gagal[] = ['baris' => $baris, 'nama' => $nama !== '' ? $nama : '—', 'alasan' => $alasan];

                    continue;
                }

                $nis = trim((string) ($data['nis'] ?? ''));
                $nis = $nis !== '' ? $nis : $this->saranNisBaru($tahunMasuk, $urutanNis, $nisAda);
                $nisAda[$nis] = true;

                $nisn = trim((string) ($data['nisn'] ?? ''));
                $nisn = $nisn !== '' ? $nisn : null;

                if ($nisn !== null) {
                    $nisnAda[$nisn] = true;
                }

                $ortuUsername = trim((string) ($data['ortu_username'] ?? ''));
                $ortuNama = trim((string) ($data['ortu_nama'] ?? ''));
                $ortuId = null;

                if ($ortuUsername !== '') {
                    $ortuId = (int) $ortuPerUsername[$ortuUsername];
                    $ortuLamaDipakai[$ortuId] = true;
                } elseif ($ortuNama !== '') {
                    $username = $this->usernameOrtuBaru($ortuNama, $semuaUsername);
                    $sandi = Str::random(10);

                    $ortu = User::create([
                        'name' => $ortuNama,
                        'username' => $username,
                        'email' => $username.'@ortu.local',
                        'password' => Hash::make($sandi, ['rounds' => $bcryptRounds]),
                        'role' => Peran::ORANG_TUA,
                        'is_active' => true,
                    ]);

                    $ortuId = $ortu->id;
                    $semuaUsername[$username] = true;
                    $ortuPerUsername[$username] = $ortuId;

                    $kredensial[] = [
                        'nama' => $ortu->name,
                        'username' => $ortu->username,
                        'sandi' => $sandi,
                    ];
                }

                Siswa::create([
                    'nis' => $nis,
                    'nisn' => $nisn,
                    'nama' => $nama,
                    'jk' => strtoupper(trim((string) ($data['jk'] ?? ''))),
                    'tanggal_lahir' => $tanggalLahir,
                    'alamat' => trim((string) ($data['alamat'] ?? '')) !== '' ? trim((string) $data['alamat']) : null,
                    'rombel_id' => $rombel[trim((string) $data['rombel'])],
                    'status' => Siswa::AKTIF,
                    'ortu_user_id' => $ortuId,
                ]);

                $dibuat++;
            }

            if ($ortuLamaDipakai !== []) {
                User::whereIn('id', array_keys($ortuLamaDipakai))
                    ->where('role', Peran::ORANG_TUA)
                    ->where('is_active', false)
                    ->update(['is_active' => true]);
            }
        });

        return ['dibuat' => $dibuat, 'gagal' => $gagal, 'kredensial' => $kredensial];
    }

    private function barisKosong(array $data): bool
    {
        foreach (self::KOLOM as $kolom) {
            if ($data[$kolom] !== '' && $data[$kolom] !== null) {
                return false;
            }
        }

        return true;
    }

    private function validasiBaris(
        array $data,
        ?string $tanggalLahir,
        array $rombel,
        array $nisAda,
        array $nisnAda,
        array $ortuPerUsername,
    ): ?string {
        if (($data['nama'] ?? '') === '') {
            return 'Nama wajib diisi.';
        }

        if (! in_array(strtoupper((string) ($data['jk'] ?? '')), ['L', 'P'], true)) {
            return 'JK harus L atau P.';
        }

        if ($tanggalLahir === null) {
            return 'Tanggal lahir tidak valid (format YYYY-MM-DD).';
        }

        if (! isset($rombel[trim((string) ($data['rombel'] ?? ''))])) {
            return 'Rombel tidak ditemukan di tahun ajaran aktif.';
        }

        $nis = trim((string) ($data['nis'] ?? ''));

        if ($nis !== '' && (mb_strlen($nis) > 30 || isset($nisAda[$nis]))) {
            return 'NIS ganda atau melebihi 30 karakter.';
        }

        $nisn = trim((string) ($data['nisn'] ?? ''));

        if ($nisn !== '' && (! ctype_digit($nisn) || mb_strlen($nisn) !== 10 || isset($nisnAda[$nisn]))) {
            return 'NISN harus 10 digit dan unik.';
        }

        $ortuUsername = trim((string) ($data['ortu_username'] ?? ''));

        if ($ortuUsername !== '' && ! isset($ortuPerUsername[$ortuUsername])) {
            return 'ortu_username tidak ditemukan sebagai akun Orang Tua.';
        }

        return null;
    }

    private function saranNisBaru(int $tahunMasuk, int &$urutan, array $nisAda): string
    {
        do {
            $nis = $tahunMasuk.str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);
            $urutan++;
        } while (isset($nisAda[$nis]));

        return $nis;
    }

    private function usernameOrtuBaru(string $nama, array $semuaUsername): string
    {
        $dasar = Str::slug($nama, '.') ?: 'ortu';
        $username = $dasar;
        $i = 1;

        while (isset($semuaUsername[$username])) {
            $username = $dasar.'.'.(++$i);
        }

        return $username;
    }

    private function tanggal(mixed $nilai): ?string
    {
        try {
            if ($nilai instanceof \DateTimeInterface) {
                return Carbon::instance($nilai)->toDateString();
            }

            if (is_numeric($nilai)) {
                return Carbon::instance(Date::excelToDateTimeObject($nilai))->toDateString();
            }

            $tanggal = Carbon::parse($nilai);

            return $tanggal->isFuture() ? null : $tanggal->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }
}
