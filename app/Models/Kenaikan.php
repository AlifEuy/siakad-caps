<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kenaikan extends Model
{
    protected $table = 'kenaikan';

    public const NAIK = 'naik';

    public const TINGGAL = 'tinggal';

    public const LULUS = 'lulus';

    public const PINDAH = 'pindah';

    public const KELUAR = 'keluar';

    public const KEPUTUSAN = [self::NAIK, self::TINGGAL, self::LULUS, self::PINDAH, self::KELUAR];

    public const HIJAU = 'hijau';

    public const KUNING = 'kuning';

    public const MERAH = 'merah';

    protected $fillable = [
        'siswa_id',
        'tahun_ajaran_id',
        'rombel_asal_id',
        'rombel_tujuan_id',
        'keputusan',
        'catatan',
        'tp_snapshot',
        'diputuskan_oleh',
    ];

    protected function casts(): array
    {
        return ['tp_snapshot' => 'array'];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function asal(): BelongsTo
    {
        return $this->belongsTo(Rombel::class, 'rombel_asal_id');
    }

    public function tujuan(): BelongsTo
    {
        return $this->belongsTo(Rombel::class, 'rombel_tujuan_id');
    }

    public static function labelKeputusan(?string $keputusan): string
    {
        return match ($keputusan) {
            self::NAIK => 'Naik kelas',
            self::TINGGAL => 'Tinggal kelas',
            self::LULUS => 'Lulus',
            self::PINDAH => 'Pindah sekolah',
            self::KELUAR => 'Keluar',
            default => '—',
        };
    }
}
