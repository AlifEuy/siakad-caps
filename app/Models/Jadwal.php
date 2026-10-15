<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    public const HARI = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];

    public const JENIS = ['mapel', 'ngaji', 'upacara', 'istirahat'];

    public const LABEL_JENIS = [
        'mapel' => 'Mapel',
        'ngaji' => 'Ngaji',
        'upacara' => 'Upacara',
        'istirahat' => 'Istirahat',
    ];

    protected $fillable = [
        'tahun_ajaran_id',
        'rombel_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'jenis',
        'mapel_id',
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

    public function label(): string
    {
        if ($this->jenis === 'mapel') {
            return $this->mapel->kode;
        }

        return self::LABEL_JENIS[$this->jenis] ?? $this->jenis;
    }
}
