<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FilterEkskulRequest extends FormRequest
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
            'ekskul_id' => ['nullable', 'exists:ekskul,id'],
            'rombel_id' => ['nullable', 'exists:rombel,id'],
        ];
    }
}
