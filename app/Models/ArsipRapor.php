<?php

namespace App\Models;

use App\Support\Peran;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipRapor extends Model
{
    protected $table = 'arsip_rapor';

    protected $fillable = ['finalisasi_rapor_id', 'siswa_id', 'data'];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }

    public function finalisasi(): BelongsTo
    {
        return $this->belongsTo(FinalisasiRapor::class, 'finalisasi_rapor_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function bolehDilihat(User $user): bool
    {
        return $user->role === Peran::ADMIN
            || ($user->role === Peran::ORANG_TUA && (int) $this->siswa->ortu_user_id === (int) $user->id)
            || ($user->role === Peran::GURU_KELAS && (int) $this->finalisasi->rombel->wali_user_id === (int) $user->id);
    }

    public function laporan(): array
    {
        $data = $this->data;
        foreach (['siswa', 'rombel', 'tahun'] as $key) {
            $data[$key] = (object) $data[$key];
        }
        foreach (['mapel' => 'mapel', 'p5' => 'projek', 'ekskul' => 'ekskul'] as $key => $model) {
            $data[$key] = array_map(function (array $row) use ($model): array {
                $row[$model] = (object) $row[$model];

                return $row;
            }, $data[$key]);
        }
        foreach (['sekolah', 'wali', 'ortu'] as $key) {
            $data['pengesahan'][$key] = $data['pengesahan'][$key] === null ? null : (object) $data['pengesahan'][$key];
        }
        $data['pengesahan']['sekolah'] = (new Pengaturan)->newFromBuilder((array) $data['pengesahan']['sekolah']);

        return $data;
    }
}
