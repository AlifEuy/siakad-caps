<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportLog extends Model
{
    protected $table = 'import_log';

    protected $fillable = ['user_id', 'dibuat', 'gagal'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
