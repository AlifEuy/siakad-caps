<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Tp extends Model
{
    protected $table = 'tp';

    public const FASE = ['A', 'B', 'C'];

    public const BATAS_FASE = [
        'A' => [1, 2],
        'B' => [3, 4],
        'C' => [5, 6],
    ];

    protected $fillable = ['mapel_id', 'fase', 'urutan', 'kompetensi', 'lingkup_materi'];

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class);
    }

    public function kktp(): HasOne
    {
        return $this->hasOne(Kktp::class);
    }

    public static function faseCocok(string $fase, Mapel $mapel): bool
    {
        [$dari, $sampai] = self::BATAS_FASE[$fase];

        return $dari <= $mapel->tingkat_sampai && $sampai >= $mapel->tingkat_dari;
    }
}
