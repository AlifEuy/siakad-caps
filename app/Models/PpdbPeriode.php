<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class PpdbPeriode extends Model
{
    protected $table = 'ppdb_periode';

    protected $fillable = [
        'tahun_ajaran_id',
        'nama',
        'tanggal_mulai',
        'tanggal_selesai',
        'kuota',
        'kuota_zonasi',
        'kuota_afirmasi',
        'kuota_pindah',
        'usia_minimal_tahun',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function pendaftar(): HasMany
    {
        return $this->hasMany(Pendaftar::class, 'periode_id');
    }

    public function dibuka(): bool
    {
        $hariIni = Carbon::today();

        return $hariIni->gte($this->tanggal_mulai) && $hariIni->lte($this->tanggal_selesai);
    }

    public function kuotaUntukJalur(string $jalur): int
    {
        return match ($jalur) {
            'zonasi' => $this->kuota_zonasi,
            'afirmasi' => $this->kuota_afirmasi,
            'pindah' => $this->kuota_pindah,
            default => 0,
        };
    }

    public function tahunMasuk(): int
    {
        return (int) explode('/', $this->tahunAjaran->nama)[0];
    }
}
