<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbsensiUnlock extends Model
{
    protected $table = 'absensi_unlock';

    protected $fillable = ['rombel_id', 'tanggal', 'dibuka_oleh'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }
}
