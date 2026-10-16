<?php

namespace App\Http\Requests\Admin;

use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SalinStrukturRequest extends FormRequest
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
        return [
            'tahun_sumber_id' => ['required', 'exists:tahun_ajaran,id', 'different:tahun_tujuan_id'],
            'tahun_tujuan_id' => ['required', 'exists:tahun_ajaran,id'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                if ($validator->errors()->hasAny(['tahun_sumber_id', 'tahun_tujuan_id'])) {
                    return;
                }

                foreach (['tahun_sumber_id' => 'sumber', 'tahun_tujuan_id' => 'tujuan'] as $field => $peran) {
                    $tahun = TahunAjaran::find($this->input($field));

                    if ($tahun && $tahun->semester !== TahunAjaran::SEMESTER_GANJIL) {
                        $validator->errors()->add($field, "Tahun {$peran} harus baris Ganjil.");
                    }
                }

                if ($validator->errors()->any()) {
                    return;
                }

                if (! Rombel::where('tahun_ajaran_id', $this->input('tahun_sumber_id'))->exists()) {
                    $validator->errors()->add('tahun_sumber_id', 'Tahun sumber belum memiliki rombel.');
                }
            },
        ];
    }
}
