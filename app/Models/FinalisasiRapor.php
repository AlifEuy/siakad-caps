<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinalisasiRapor extends Model
{
    protected $table = 'finalisasi_rapor';

    protected $fillable = ['rombel_id', 'tahun_ajaran_id', 'finalized_at', 'finalized_by'];

    protected function casts(): array
    {
        return ['finalized_at' => 'datetime'];
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public static function terkunci(Rombel $rombel): bool
    {
        $rombel->loadMissing('tahunAjaran');

        return static::where('rombel_id', $rombel->id)
            ->where('tahun_ajaran_id', $rombel->tahunAjaran->efektif()->id)
            ->exists();
    }
}
