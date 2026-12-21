<?php

namespace App\Actions\Siswa;

use App\Actions\Berkas\SimpanGambarWebp;
use App\Models\Siswa;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SimpanSiswa
{
    public function __construct(private SimpanGambarWebp $gambar) {}

    public function handle(
        array $data,
        ?Siswa $siswa = null,
        ?UploadedFile $foto = null,
        bool $hapusFoto = false,
    ): Siswa {
        return DB::transaction(function () use ($data, $siswa, $foto, $hapusFoto) {
            [$ortuId, $sandi] = $this->ortuId($data, $siswa);

            $isi = [
                ...Arr::only($data, ['nis', 'nisn', 'nama', 'jk', 'tanggal_lahir', 'alamat', 'rombel_id', 'status']),
                'ortu_user_id' => $ortuId,
            ];

            $fotoLama = $siswa?->foto;

            if ($foto) {
                $isi['foto'] = $this->gambar->handle($foto, 'siswa/foto', 600, 80, 'putih', 'foto');
            } elseif ($hapusFoto) {
                $isi['foto'] = null;
            }

            $siswa ??= new Siswa;
            $siswa->fill($isi);
            $siswa->save();
            $siswa = $siswa->refresh();
            $siswa->sandiBaru = $sandi;

            if ($fotoLama && $fotoLama !== $siswa->foto && str_starts_with($fotoLama, 'siswa/foto/')) {
                Storage::disk('public')->delete($fotoLama);
            }

            if ($siswa->orangTua) {
                $siswa->orangTua->sinkronkanStatusOrtu();
            }

            return $siswa;
        });
    }

    public static function usernameOrtu(string $nama): string
    {
        $dasar = Str::slug($nama, '.') ?: 'ortu';
        $username = $dasar;
        $i = 1;

        while (User::where('username', $username)->exists()) {
            $username = $dasar.'.'.(++$i);
        }

        return $username;
    }

    /** @return array{0: ?int, 1: ?string} id ortu + kata sandi polos bila akun baru dibuat */
    private function ortuId(array $data, ?Siswa $siswa): array
    {
        if (! empty($data['ortu_user_id'])) {
            return [(int) $data['ortu_user_id'], null];
        }

        if ($siswa !== null || empty($data['ortu_nama'])) {
            return [null, null];
        }

        $username = $data['ortu_username'] ?? static::usernameOrtu($data['ortu_nama']);
        $sandi = $data['ortu_password'] ?? Str::random(10);

        $ortu = User::create([
            'name' => $data['ortu_nama'],
            'username' => $username,
            'email' => $data['ortu_email'] ?? $username.'@ortu.local',
            'password' => $sandi,
            'role' => Peran::ORANG_TUA,
        ]);

        return [$ortu->id, empty($data['ortu_password']) ? $sandi : null];
    }
}
