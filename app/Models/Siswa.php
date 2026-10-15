<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'nis',
        'nisn',
        'nama',
        'jk',
        'tanggal_lahir',
        'alamat',
        'rombel_id',
        'ortu_user_id',
        'status',
    ];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }

    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ortu_user_id');
    }
}
