<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbsensiLock extends Model
{
    protected $table = 'absensi_lock';

    public const DIKUNCI = 'dikunci';

    protected $fillable = ['rombel_id', 'tanggal', 'dikunci_oleh'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }
}
