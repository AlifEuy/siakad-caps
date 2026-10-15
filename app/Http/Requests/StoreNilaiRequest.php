<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreNilaiRequest extends FormRequest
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
            'tp_id' => ['required', 'exists:tp,id'],
            'rombel_id' => ['required', 'exists:rombel,id'],
            'nilai' => ['nullable', 'array'],
            'nilai.*.formatif' => ['nullable', 'integer', 'min:0', 'max:100'],
            'nilai.*.sumatif' => ['nullable', 'integer', 'min:0', 'max:100'],
            'nilai.*.deskripsi' => ['nullable', 'string'],
        ];
    }
}
