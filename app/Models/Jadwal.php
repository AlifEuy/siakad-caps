<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    public const HARI = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];

    public const JENIS = ['mapel', 'istirahat', 'custom'];

    public const LABEL_JENIS = [
        'mapel' => 'Mapel',
        'istirahat' => 'Istirahat',
        'custom' => 'Custom',
    ];

    protected $fillable = [
        'tahun_ajaran_id',
        'rombel_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'jenis',
        'mapel_id',
        'kegiatan',
        'pengajar_user_id',
    ];

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class);
    }

    public function pengajar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengajar_user_id');
    }

    public function scopeDiajarOleh(Builder $query, int $userId): Builder
    {
        return $query->where('jenis', 'mapel')->where('pengajar_user_id', $userId);
    }

    public function scopeTahunAktif(Builder $query): Builder
    {
        return $query->whereHas('rombel', fn ($rombel) => $rombel->tahunAktif());
    }

    public function label(): string
    {
        if ($this->jenis === 'mapel') {
            return $this->mapel->kode;
        }

        if ($this->jenis === 'custom') {
            return $this->kegiatan ?? self::LABEL_JENIS['custom'];
        }

        return self::LABEL_JENIS[$this->jenis] ?? $this->jenis;
    }
}
