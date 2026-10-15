<?php

namespace App\Support;

class Peran
{
    public const ADMIN = 'admin';

    public const GURU_KELAS = 'guru_kelas';

    public const GURU_MAPEL = 'guru_mapel';

    public const ORANG_TUA = 'orang_tua';

    public const ALL = [
        self::ADMIN,
        self::GURU_KELAS,
        self::GURU_MAPEL,
        self::ORANG_TUA,
    ];

    public const LABELS = [
        self::ADMIN => 'Admin',
        self::GURU_KELAS => 'Guru Kelas',
        self::GURU_MAPEL => 'Guru Mapel',
        self::ORANG_TUA => 'Orang Tua',
    ];

    public static function label(string $peran): string
    {
        return self::LABELS[$peran] ?? $peran;
    }
}
