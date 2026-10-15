<?php

namespace App\Http\Requests\Admin;

use App\Models\Tp;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CpRequest extends FormRequest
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
            'mapel_id' => ['required', 'exists:mapel,id'],
            'fase' => ['required', Rule::in(Tp::FASE)],
            'teks' => ['required', 'string'],
        ];
    }
}
