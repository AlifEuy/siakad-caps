<?php

namespace App\Http\Requests\Admin;

use App\Models\TahunAjaran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TahunAjaranRequest extends FormRequest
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
            'nama' => [
                'required',
                'string',
                'max:9',
                'regex:/^\d{4}\/\d{4}$/',
                Rule::unique('tahun_ajaran')
                    ->where('semester', $this->input('semester'))
                    ->ignore($this->route('tahun')?->id),
            ],
            'semester' => ['required', Rule::in([TahunAjaran::SEMESTER_GANJIL, TahunAjaran::SEMESTER_GENAP])],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'kunci_nilai' => ['nullable', 'date'],
        ];
    }
}
