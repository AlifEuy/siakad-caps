<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajaran';

    public const SEMESTER_GANJIL = 'ganjil';

    public const SEMESTER_GENAP = 'genap';

    protected $fillable = ['nama', 'semester', 'tanggal_mulai', 'tanggal_selesai', 'kunci_nilai', 'aktif'];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'kunci_nilai' => 'date',
            'aktif' => 'boolean',
        ];
    }

    public function rombel(): HasMany
    {
        return $this->hasMany(Rombel::class);
    }

    public function ppdbPeriode(): HasMany
    {
        return $this->hasMany(PpdbPeriode::class);
    }

    public function getTahunMulaiAttribute(): int
    {
        return (int) explode('/', $this->nama)[0];
    }

    public function getLabelAttribute(): string
    {
        return $this->nama.' '.ucfirst($this->semester).($this->aktif ? ' (Aktif)' : '');
    }

    public static function aktif(): ?self
    {
        return static::where('aktif', true)->first();
    }

    public static function switchActiveTo(self $tahun): void
    {
        static::where('aktif', true)->update(['aktif' => false]);
        $tahun->update(['aktif' => true]);
    }

    public function scopeGanjil(Builder $query): Builder
    {
        return $query->where('semester', self::SEMESTER_GANJIL);
    }

    public function scopeGenap(Builder $query): Builder
    {
        return $query->where('semester', self::SEMESTER_GENAP);
    }

    public function deletionError(): ?string
    {
        if ($this->aktif) {
            return 'Tidak bisa menghapus tahun ajaran yang sedang aktif. Aktifkan periode lain terlebih dahulu.';
        }

        if ($this->rombel()->exists()) {
            return "Tidak bisa menghapus {$this->nama} karena masih memiliki data rombel.";
        }

        if ($this->ppdbPeriode()->exists()) {
            return "Tidak bisa menghapus {$this->nama} karena masih memiliki data PPDB.";
        }

        return null;
    }
}
