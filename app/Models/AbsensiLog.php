<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbsensiLog extends Model
{
    protected $table = 'absensi_log';

    public const DIBUKA = 'dibuka';

    public const DISIMPAN = 'disimpan';

    public const TERKUNCI_OTOMATIS = 'terkunci_otomatis';

    public const DIKUNCI = 'dikunci';

    public const DIBUKA_ADMIN = 'dibuka_admin';

    protected $fillable = ['rombel_id', 'tanggal', 'aksi', 'user_id'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
