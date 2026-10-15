<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MapelRequest extends FormRequest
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
        $abaikan = $this->route('mapel')?->id;

        return [
            'kode' => ['required', 'string', 'max:20', Rule::unique('mapel')->ignore($abaikan)],
            'nama' => ['required', 'string', 'max:255', Rule::unique('mapel')->ignore($abaikan)],
            'tingkat_dari' => ['required', 'integer', 'min:1', 'max:6'],
            'tingkat_sampai' => ['required', 'integer', 'min:1', 'max:6', 'gte:tingkat_dari'],
            'is_mulok' => ['sometimes', 'boolean'],
        ];
    }
}
