<?php

namespace App\Http\Requests;

use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterPenggunaRequest extends FormRequest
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
            'peran' => ['nullable', Rule::in(Peran::ALL)],
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif'])],
        ];
    }
}