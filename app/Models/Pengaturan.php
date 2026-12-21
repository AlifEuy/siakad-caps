<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
        'nama_sekolah',
        'npsn',
        'alamat',
        'kepala_sekolah',
        'pemerintah',
        'dinas_pendidikan',
        'kota',
        'nip_kepala_sekolah',
        'logo_path',
        'hari_libur',
        'jam_masuk',
        'jam_pulang',
    ];

    public static function current(): self
    {
        return static::firstOrCreate([]);
    }
}
