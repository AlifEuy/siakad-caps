<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FilterNilaiRequest extends FormRequest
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
            'mapel_id' => ['nullable', 'exists:mapel,id'],
            'rombel_id' => ['nullable', 'exists:rombel,id'],
            'tp_id' => ['nullable', 'exists:tp,id'],
            'tab' => ['nullable', 'in:input,leger'],
        ];
    }
}
