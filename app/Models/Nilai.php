<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nilai extends Model
{
    protected $table = 'nilai';

    protected $fillable = ['tp_id', 'siswa_id', 'tahun_ajaran_id', 'formatif', 'sumatif', 'deskripsi'];

    public function tp(): BelongsTo
    {
        return $this->belongsTo(Tp::class);
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function akhir(): ?int
    {
        return $this->sumatif;
    }

    public function tuntas(?int $ambang): ?bool
    {
        if ($this->sumatif === null || $ambang === null) {
            return null;
        }

        return $this->sumatif >= $ambang;
    }
}
