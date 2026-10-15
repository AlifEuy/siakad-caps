<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    protected $table = 'mapel';

    protected $fillable = ['kode', 'nama', 'tingkat_dari', 'tingkat_sampai', 'is_mulok'];

    protected function casts(): array
    {
        return ['is_mulok' => 'boolean'];
    }

    public function berlakuUntukTingkat(int $tingkat): bool
    {
        return $tingkat >= $this->tingkat_dari && $tingkat <= $this->tingkat_sampai;
    }
}
