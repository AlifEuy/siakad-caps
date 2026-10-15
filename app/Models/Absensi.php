<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $table = 'absensi';

    public const HADIR = 'hadir';

    public const IZIN = 'izin';

    public const SAKIT = 'sakit';

    public const ALPA = 'alpa';

    public const STATUS = [self::HADIR, self::IZIN, self::SAKIT, self::ALPA];

    protected $fillable = [
        'rombel_id',
        'siswa_id',
        'tanggal',
        'status',
        'catatan',
        'bukti_path',
        'terverifikasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'terverifikasi' => 'boolean',
        ];
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }
}
