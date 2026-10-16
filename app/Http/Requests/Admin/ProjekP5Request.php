<?php

namespace App\Http\Requests\Admin;

use App\Models\ProjekP5;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjekP5Request extends FormRequest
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
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'tema' => ['required', Rule::in(array_keys(ProjekP5::TEMA))],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'pembina_user_id' => [
                'nullable',
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    if (! $value) {
                        return;
                    }
                    $pembina = User::find($value);

                    if ($pembina === null || ! in_array($pembina->role, [Peran::GURU_KELAS, Peran::GURU_MAPEL], true)) {
                        $fail('Pembina harus Guru Kelas atau Guru Mapel.');
                    } elseif (! $pembina->is_active) {
                        $fail('Pembina harus akun aktif. Aktifkan dulu atau pilih guru lain.');
                    }
                },
            ],
        ];
    }
}
