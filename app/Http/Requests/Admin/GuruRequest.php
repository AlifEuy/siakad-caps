<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class GuruRequest extends FormRequest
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
        $abaikan = $this->route('guru')?->id;

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'lowercase', 'max:255', Rule::unique(User::class)->ignore($abaikan)],
            'nip' => ['nullable', 'string', 'max:30', Rule::unique(User::class)->ignore($abaikan)],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($abaikan)],
            'role' => ['required', Rule::in([Peran::GURU_KELAS, Peran::GURU_MAPEL])],
        ];

        if ($this->isMethod('post')) {
            $rules['password'] = ['required', 'confirmed', Password::min(8)];
        }

        return $rules;
    }
}
