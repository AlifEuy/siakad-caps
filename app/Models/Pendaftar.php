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

    public const STATUS_TERVERIFIKASI = 'terverifikasi';

    public const STATUS_LOLOS = 'lolos';

    public const STATUS_CADANGAN = 'cadangan';

    public const STATUS_DITOLAK = 'ditolak';

    public const STATUS_DAFTAR_ULANG = 'daftar_ulang';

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
