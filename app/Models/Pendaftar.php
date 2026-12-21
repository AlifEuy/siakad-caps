<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Pendaftar extends Model
{
    protected $table = 'ppdb_pendaftar';

    public const JALUR = ['zonasi', 'afirmasi', 'pindah'];

    public const STATUS_DRAF = 'draf';

    public const STATUS_MENUNGGU = 'menunggu_verifikasi';

    public const STATUS_PERLU_PERBAIKAN = 'perlu_perbaikan';

    public const STATUS_TERVERIFIKASI = 'terverifikasi';

    public const STATUS_LOLOS = 'lolos';

    public const STATUS_CADANGAN = 'cadangan';

    public const STATUS_DITOLAK = 'ditolak';

    public const STATUS_DAFTAR_ULANG = 'daftar_ulang';

    public const VERIF_MENUNGGU = 'menunggu';

    public const VERIF_SESUAI = 'sesuai';

    public const VERIF_TIDAK_SESUAI = 'tidak_sesuai';

    public const BERKAS = [
        'kk' => 'dok_kk',
        'akta' => 'dok_akta',
        'foto' => 'dok_foto',
    ];

    protected $fillable = [
        'periode_id',
        'no_registrasi',
        'jalur',
        'nama',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jk',
        'agama',
        'jarak_meter',
        'alamat',
        'ortu_nama',
        'ortu_nik',
        'ortu_pekerjaan',
        'ortu_kontak',
        'ortu_alamat',
        'dok_kk',
        'dok_akta',
        'dok_foto',
        'verif_kk',
        'verif_akta',
        'verif_foto',
        'catatan_kk',
        'catatan_akta',
        'catatan_foto',
        'status',
        'catatan_verifikasi',
        'siswa_id',
    ];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PpdbPeriode::class, 'periode_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function terkirim(): bool
    {
        return $this->status !== self::STATUS_DRAF;
    }

    public function berkasLengkap(): bool
    {
        foreach (self::BERKAS as $kolom) {
            if (! $this->{$kolom}) {
                return false;
            }
        }

        return true;
    }

    public function statusVerifikasi(string $jenis): string
    {
        return $this->{'verif_'.$jenis} ?: self::VERIF_MENUNGGU;
    }

    public function catatanVerifikasiBerkas(string $jenis): ?string
    {
        return $this->{'catatan_'.$jenis};
    }

    public function semuaBerkasSesuai(): bool
    {
        foreach (array_keys(self::BERKAS) as $jenis) {
            if ($this->statusVerifikasi($jenis) !== self::VERIF_SESUAI) {
                return false;
            }
        }

        return true;
    }

    public function adaBerkasTidakSesuai(): bool
    {
        foreach (array_keys(self::BERKAS) as $jenis) {
            if ($this->statusVerifikasi($jenis) === self::VERIF_TIDAK_SESUAI) {
                return true;
            }
        }

        return false;
    }

    public function labelStatus(): string
    {
        return match ($this->status) {
            self::STATUS_DRAF => 'Draf',
            self::STATUS_MENUNGGU => 'Menunggu Verifikasi',
            self::STATUS_PERLU_PERBAIKAN => 'Perlu Perbaikan',
            self::STATUS_TERVERIFIKASI => 'Terverifikasi',
            self::STATUS_LOLOS => 'Lolos',
            self::STATUS_CADANGAN => 'Cadangan',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_DAFTAR_ULANG => 'Daftar Ulang',
            default => $this->status,
        };
    }

    public function labelVerifikasi(string $jenis): string
    {
        return match ($this->statusVerifikasi($jenis)) {
            self::VERIF_SESUAI => 'Sesuai',
            self::VERIF_TIDAK_SESUAI => 'Tidak Sesuai',
            default => 'Menunggu',
        };
    }

    public function usiaBulanPerJuli(): int
    {
        $acuan = Carbon::create($this->periode->tahunMasuk(), 7, 1);

        if ($this->tanggal_lahir->gt($acuan)) {
            return 0;
        }

        return (int) $this->tanggal_lahir->diffInMonths($acuan);
    }

    public function labelPrioritas(): string
    {
        $bulan = $this->usiaBulanPerJuli();

        if ($bulan >= 84) {
            return 'Prioritas Utama';
        }

        if ($bulan >= 72) {
            return 'Prioritas';
        }

        return 'Di bawah usia minimal';
    }
}
