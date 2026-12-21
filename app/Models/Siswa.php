<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Siswa extends Model
{
    protected $table = 'siswa';

    public const AKTIF = 'aktif';

    public const NONAKTIF = 'nonaktif';

    public const LULUS = 'lulus';

    public const STATUS = [self::AKTIF, self::NONAKTIF, self::LULUS];

    protected $fillable = [
        'nis',
        'nisn',
        'nama',
        'foto',
        'jk',
        'tanggal_lahir',
        'alamat',
        'rombel_id',
        'ortu_user_id',
        'status',
    ];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }

    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ortu_user_id');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', self::AKTIF);
    }

    public static function saranNis(int $tahunMasuk): string
    {
        $urutan = static::where('nis', 'like', $tahunMasuk.'%')->count() + 1;

        do {
            $nis = $tahunMasuk.str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);
            $urutan++;
        } while (static::where('nis', $nis)->exists());

        return $nis;
    }
}
