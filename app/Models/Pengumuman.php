<?php

namespace App\Models;

use App\Support\Peran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    public const SEMUA = 'semua';

    public const GURU = 'guru';

    public const ORANG_TUA = 'orang_tua';

    public const TARGET = [self::SEMUA, self::GURU, self::ORANG_TUA];

    protected $fillable = ['judul', 'isi', 'target', 'tayang_at', 'pin'];

    protected function casts(): array
    {
        return [
            'tayang_at' => 'datetime',
            'pin' => 'boolean',
        ];
    }

    public function scopeTayang(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('tayang_at')->orWhere('tayang_at', '<=', now()));
    }

    public function scopeTerbaru(Builder $query): Builder
    {
        return $query->orderByDesc('pin')->orderByDesc('tayang_at')->orderByDesc('id');
    }

    public function scopeUntukPeran(Builder $query, string $peran): Builder
    {
        $target = match ($peran) {
            Peran::GURU_KELAS, Peran::GURU_MAPEL => self::GURU,
            Peran::ORANG_TUA => self::ORANG_TUA,
            default => null,
        };

        return $query->when($target, fn ($q) => $q->whereIn('target', [self::SEMUA, $target]));
    }

    public static function labelTarget(string $target): string
    {
        return match ($target) {
            self::SEMUA => 'Semua',
            self::GURU => 'Guru',
            self::ORANG_TUA => 'Orang Tua',
            default => $target,
        };
    }
}
