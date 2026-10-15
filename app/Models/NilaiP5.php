<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiP5 extends Model
{
    protected $table = 'nilai_p5';

    public const PREDIKAT = [
        'MB' => 'Mulai Berkembang',
        'SB' => 'Sedang Berkembang',
        'BSH' => 'Berkembang Sesuai Harapan',
        'SAB' => 'Sangat Berkembang',
    ];

    protected $fillable = ['projek_id', 'siswa_id', 'predikat', 'deskripsi'];

    public function projek(): BelongsTo
    {
        return $this->belongsTo(ProjekP5::class, 'projek_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public static function labelPredikat(?string $predikat): string
    {
        return $predikat ? (self::PREDIKAT[$predikat] ?? $predikat) : '—';
    }
}
