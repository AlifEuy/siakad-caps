<?php

namespace App\Http\Requests\Admin;

use App\Models\Siswa;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class SiswaRequest extends FormRequest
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
        $abaikan = $this->route('siswa')?->id;
        $boleh = [Siswa::AKTIF, Siswa::NONAKTIF];

        if ($this->route('siswa')?->status === Siswa::LULUS) {
            $boleh[] = Siswa::LULUS;
        }

        $rules = [
            'nis' => ['required', 'string', 'max:30', Rule::unique('siswa')->ignore($abaikan)],
            'nisn' => ['nullable', 'digits:10', Rule::unique('siswa')->ignore($abaikan)],
            'nama' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['sometimes', 'boolean'],
            'jk' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'alamat' => ['nullable', 'string'],
            'rombel_id' => ['nullable', 'exists:rombel,id'],
            'status' => ['sometimes', Rule::in($boleh)],
            'ortu_user_id' => [
                'nullable',
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    $ortu = User::find($value);

                    if ($ortu === null || $ortu->role !== Peran::ORANG_TUA) {
                        $fail('Orang tua tertaut harus akun Orang Tua.');
                    }
                },
            ],
        ];

        if ($this->isMethod('post')) {
            $rules += [
                'ortu_nama' => ['required_without:ortu_user_id', 'string', 'max:255'],
                'ortu_username' => ['required_without:ortu_user_id', 'string', 'lowercase', 'max:255', Rule::unique(User::class, 'username')],
                'ortu_email' => ['required_without:ortu_user_id', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class, 'email')],
                'ortu_password' => ['required_without:ortu_user_id', 'confirmed', Password::min(8)],
            ];
        }

        return $rules;
    }
}
