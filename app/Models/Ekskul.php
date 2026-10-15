<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ekskul extends Model
{
    protected $table = 'ekskul';

    public const WAJIB = 'wajib';

    public const PILIHAN = 'pilihan';

    public const JENIS = [self::WAJIB, self::PILIHAN];

    protected $fillable = ['nama', 'jenis', 'pembina_user_id'];

    public function pembina(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembina_user_id');
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(NilaiEkskul::class, 'ekskul_id');
    }
}
