<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HariLiburRequest extends FormRequest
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
        $abaikan = $this->route('hari_libur')?->id;

        return [
            'keterangan' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date', Rule::unique('hari_libur')->ignore($abaikan)],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal'],
        ];
    }
}
