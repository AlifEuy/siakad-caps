<?php

namespace App\Http\Requests\Admin;

use App\Models\Pendaftar;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifikasiBerkasRequest extends FormRequest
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
        $aturan = ['required', Rule::in([
            Pendaftar::VERIF_MENUNGGU,
            Pendaftar::VERIF_SESUAI,
            Pendaftar::VERIF_TIDAK_SESUAI,
        ])];

        $rules = [];

        foreach (array_keys(Pendaftar::BERKAS) as $jenis) {
            $rules['verif.'.$jenis] = $aturan;
            $rules['catatan.'.$jenis] = [
                'nullable',
                'string',
                'max:1000',
                'required_if:verif.'.$jenis.','.Pendaftar::VERIF_TIDAK_SESUAI,
            ];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'catatan.*.required_if' => 'Catatan wajib diisi untuk berkas yang tidak sesuai.',
        ];
    }
}
