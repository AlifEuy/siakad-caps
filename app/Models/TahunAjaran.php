<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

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

    /** Label untuk data tahunan yang mengikuti semester berjalan. */
    public function getLabelEfektifAttribute(): string
    {
        return $this->efektif()->label;
    }

    public static function aktif(): ?self
    {
        return static::where('aktif', true)->first();
    }

    /** Baris ganjil se-nama: identitas rombel, jadwal, dan ampu yang tak mengenal semester. */
    public function identitas(): self
    {
        if ($this->semester === self::SEMESTER_GANJIL) {
            return $this;
        }

        return static::where('nama', $this->nama)->where('semester', self::SEMESTER_GANJIL)->first() ?? $this;
    }

    /** Baris semester berjalan: aktif bila se-nama, sonst baris sendiri. */
    public function efektif(): self
    {
        $aktif = static::aktif();

        if ($aktif && $aktif->nama === $this->nama) {
            return $aktif;
        }

        return $this;
    }

    public static function switchActiveTo(self $tahun): void
    {
        DB::transaction(function () use ($tahun): void {
            static::where('aktif', true)->whereKeyNot($tahun->id)->update(['aktif' => false]);
            static::whereKey($tahun->id)->update(['aktif' => true]);
            $tahun->refresh();
        });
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

        if (FinalisasiRapor::where('tahun_ajaran_id', $this->id)->exists()) {
            return "Tidak bisa menghapus {$this->nama} karena masih memiliki rapor final.";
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
