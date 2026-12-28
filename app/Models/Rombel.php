<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rombel extends Model
{
    protected $table = 'rombel';

    protected $fillable = ['tahun_ajaran_id', 'tingkat', 'nama', 'wali_user_id', 'kapasitas'];

    /** Rombel dipakai sepanjang tahun, termasuk saat semester aktif Genap. */
    public function scopeTahunAktif(Builder $query): Builder
    {
        $nama = TahunAjaran::aktif()?->nama;

        return $query->whereHas('tahunAjaran', fn ($tahun) => $tahun->where('nama', $nama));
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function wali(): BelongsTo
    {
        return $this->belongsTo(User::class, 'wali_user_id');
    }

    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class);
    }
}
