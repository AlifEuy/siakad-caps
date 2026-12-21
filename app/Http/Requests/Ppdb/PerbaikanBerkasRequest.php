<?php

namespace App\Http\Requests\Ppdb;

use App\Models\Pendaftar;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PerbaikanBerkasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $pendaftar = Pendaftar::find(session('ppdb_perbaikan_id'));

        if (! $pendaftar) {
            return [];
        }

        $rules = [];

        foreach (array_keys(Pendaftar::BERKAS) as $jenis) {
            if ($pendaftar->statusVerifikasi($jenis) !== Pendaftar::VERIF_TIDAK_SESUAI) {
                continue;
            }

            $rules['dok_'.$jenis] = $jenis === 'foto'
                ? ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
                : ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'];
        }

        return $rules;
    }
}
