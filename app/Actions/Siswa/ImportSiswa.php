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
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ImportSiswa
{
    public const KOLOM = ['nis', 'nisn', 'nama', 'jk', 'tanggal_lahir', 'alamat', 'rombel', 'ortu_username', 'ortu_nama'];

    public function __construct(private SimpanSiswa $simpan) {}

    /**
     * @return array{dibuat: int, gagal: list<array{baris: int, nama: string, alasan: string}>, kredensial: list<array{nama: string, username: string, sandi: string}>}
     */
    public function handle(string $path, int $tahunId): array
    {
        $impor = new LembarSiswa;
        Excel::import($impor, $path);
        $lembar = $impor->baris;
        array_shift($lembar);

        $tahun = TahunAjaran::findOrFail($tahunId);
        $tahunMasuk = (int) explode('/', $tahun->nama)[0];
        $rombel = Rombel::where('tahun_ajaran_id', $tahunId)->pluck('id', 'nama');

        $dibuat = 0;
        $gagal = [];
        $kredensial = [];
        $nisFile = [];

        DB::transaction(function () use ($lembar, $tahunMasuk, $rombel, &$dibuat, &$gagal, &$kredensial, &$nisFile) {
            foreach (array_values($lembar) as $indeks => $kolom) {
                $baris = $indeks + 2;
                $data = array_combine(self::KOLOM, array_pad(array_slice($kolom, 0, count(self::KOLOM)), count(self::KOLOM), null));
                $data = array_map(fn ($v) => is_string($v) ? trim($v) : $v, $data);
                $nama = (string) ($data['nama'] ?? '');

                if ($this->barisKosong($data)) {
                    continue;
                }

                $alasan = $this->validasiBaris($data, $rombel, $nisFile);

                if ($alasan !== null) {
                    $gagal[] = ['baris' => $baris, 'nama' => $nama !== '' ? $nama : '—', 'alasan' => $alasan];

                    continue;
                }

                $nis = trim((string) ($data['nis'] ?? ''));
                $nis = $nis !== '' ? $nis : Siswa::saranNis($tahunMasuk);
                $nisFile[] = $nis;

                $ortuUsername = trim((string) ($data['ortu_username'] ?? ''));
                $ortuId = $ortuUsername !== '' ? User::where('username', $ortuUsername)->value('id') : null;
                $ortuNama = trim((string) ($data['ortu_nama'] ?? ''));

                $siswa = $this->simpan->handle([
                    'nis' => $nis,
                    'nisn' => trim((string) ($data['nisn'] ?? '')) !== '' ? trim((string) $data['nisn']) : null,
                    'nama' => $nama,
                    'jk' => strtoupper(trim((string) ($data['jk'] ?? ''))),
                    'tanggal_lahir' => $this->tanggal($data['tanggal_lahir']),
                    'alamat' => trim((string) ($data['alamat'] ?? '')) !== '' ? trim((string) $data['alamat']) : null,
                    'rombel_id' => $rombel[trim((string) $data['rombel'])],
                    'status' => Siswa::AKTIF,
                    'ortu_user_id' => $ortuId,
                    'ortu_nama' => $ortuId ? null : ($ortuNama !== '' ? $ortuNama : null),
                ]);

                $dibuat++;

                if ($siswa->sandiBaru) {
                    $kredensial[] = [
                        'nama' => $siswa->orangTua->name,
                        'username' => $siswa->orangTua->username,
                        'sandi' => $siswa->sandiBaru,
                    ];
                }
            }
        });

        return ['dibuat' => $dibuat, 'gagal' => $gagal, 'kredensial' => $kredensial];
    }

    private function barisKosong(array $data): bool
    {
        foreach (['nis', 'nisn', 'nama', 'jk', 'tanggal_lahir', 'alamat', 'rombel', 'ortu_username', 'ortu_nama'] as $kolom) {
            if ($data[$kolom] !== '' && $data[$kolom] !== null) {
                return false;
            }
        }

        return true;
    }

    private function validasiBaris(array $data, object $rombel, array $nisFile): ?string
    {
        if (($data['nama'] ?? '') === '') {
            return 'Nama wajib diisi.';
        }

        if (! in_array(strtoupper((string) ($data['jk'] ?? '')), ['L', 'P'], true)) {
            return 'JK harus L atau P.';
        }

        if ($this->tanggal($data['tanggal_lahir'] ?? null) === null) {
            return 'Tanggal lahir tidak valid (format YYYY-MM-DD).';
        }

        if (! isset($rombel[trim((string) ($data['rombel'] ?? ''))])) {
            return 'Rombel tidak ditemukan di tahun ajaran aktif.';
        }

        $nis = trim((string) ($data['nis'] ?? ''));

        if ($nis !== '' && (mb_strlen($nis) > 30 || in_array($nis, $nisFile, true) || Siswa::where('nis', $nis)->exists())) {
            return 'NIS ganda atau melebihi 30 karakter.';
        }

        $nisn = trim((string) ($data['nisn'] ?? ''));

        if ($nisn !== '' && (! ctype_digit($nisn) || mb_strlen($nisn) !== 10 || Siswa::where('nisn', $nisn)->exists())) {
            return 'NISN harus 10 digit dan unik.';
        }

        $ortuUsername = trim((string) ($data['ortu_username'] ?? ''));

        if ($ortuUsername !== '') {
            $ortu = User::where('username', $ortuUsername)->first();

            if (! $ortu || $ortu->role !== Peran::ORANG_TUA) {
                return 'ortu_username tidak ditemukan sebagai akun Orang Tua.';
            }
        }

        return null;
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
