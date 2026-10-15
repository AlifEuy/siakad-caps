<?php

namespace App\Actions\Tp;

use App\Models\Tp;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class SimpanTp
{
    public function handle(array $data, ?Tp $tp = null): Tp
    {
        return DB::transaction(function () use ($data, $tp) {
            $tp ??= new Tp;
            $tp->fill(Arr::only($data, ['mapel_id', 'fase', 'urutan', 'kompetensi', 'lingkup_materi']));
            $tp->save();

            $tp->kktp()->updateOrCreate(
                ['tp_id' => $tp->id],
                Arr::only($data, ['ambang', 'perlu_bimbingan', 'cukup', 'baik', 'sangat_baik'])
            );

            return $tp->refresh();
        });
    }
}
