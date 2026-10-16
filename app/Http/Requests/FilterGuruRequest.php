<?php

namespace App\Http\Requests;

use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterGuruRequest extends FormRequest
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
            'tipe' => ['nullable', Rule::in([Peran::GURU_KELAS, Peran::GURU_MAPEL])],
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif'])],
            'tahun_ajaran_id' => ['nullable', 'exists:tahun_ajaran,id'],
        ];
    }
}
