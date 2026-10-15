<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kktp extends Model
{
    protected $table = 'kktp';

    protected $fillable = ['tp_id', 'ambang', 'perlu_bimbingan', 'cukup', 'baik', 'sangat_baik'];

    public function tp(): BelongsTo
    {
        return $this->belongsTo(Tp::class);
    }
}
