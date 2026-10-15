<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjekP5 extends Model
{
    protected $table = 'projek_p5';

    public const TEMA = [
        'gaya_hidup_berkelanjutan' => 'Gaya Hidup Berkelanjutan',
        'kearifan_lokal' => 'Kearifan Lokal',
        'bhinneka_tunggal_ika' => 'Bhinneka Tunggal Ika',
        'bangunlah_jiwa_raganya' => 'Bangunlah Jiwa dan Raganya',
        'rekayasa_teknologi' => 'Rekayasa dan Teknologi',
        'kewirausahaan' => 'Kewirausahaan',
    ];

    protected $fillable = ['tahun_ajaran_id', 'tema', 'judul', 'deskripsi', 'pembina_user_id'];

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function pembina(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembina_user_id');
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(NilaiP5::class, 'projek_id');
    }

    public static function labelTema(string $tema): string
    {
        return self::TEMA[$tema] ?? $tema;
    }
}
