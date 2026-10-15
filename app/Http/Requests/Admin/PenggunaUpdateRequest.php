<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PenggunaUpdateRequest extends FormRequest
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
        $abaikan = $this->route('pengguna')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'lowercase', 'max:255', Rule::unique(User::class)->ignore($abaikan)],
            'nip' => ['nullable', 'string', 'max:30', Rule::unique(User::class)->ignore($abaikan)],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($abaikan)],
            'role' => ['required', Rule::in(Peran::ALL)],
        ];
    }
}
