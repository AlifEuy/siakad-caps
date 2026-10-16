<?php

namespace App\Http\Requests\Admin;

use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RombelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('nama'))) {
            $nama = strtoupper(trim($this->input('nama')));

            if (preg_match('/^[A-Z]$/', $nama) && $this->input('tingkat') !== null) {
                $nama = $this->input('tingkat').$nama;
            }

            $this->merge(['nama' => $nama]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $tahunId = $this->input('tahun_ajaran_id');
        $abaikan = $this->route('rombel')?->id;

        return [
            'tahun_ajaran_id' => [
                'required',
                'exists:tahun_ajaran,id',
                function ($attribute, $value, $fail) {
                    $tahun = TahunAjaran::find($value);

                    if ($tahun === null || $tahun->semester !== TahunAjaran::SEMESTER_GANJIL) {
                        $fail('Rombel mengacu ke tahun ajaran (baris Ganjil).');
                    }
                },
            ],
            'tingkat' => ['required', 'integer', 'min:1', 'max:6'],
            'nama' => [
                'required',
                'string',
                'max:10',
                Rule::unique('rombel')
                    ->where('tahun_ajaran_id', $tahunId)
                    ->where('tingkat', $this->input('tingkat'))
                    ->ignore($abaikan),
                function ($attribute, $value, $fail) use ($tahunId, $abaikan) {
                    $nama = strtoupper(trim((string) $value));
                    $tingkat = (string) $this->input('tingkat');

                    if (preg_match('/^[A-Z]$/', $nama)) {
                        $nama = $tingkat.$nama;
                    }

                    $adaSaudara = Rombel::where('tahun_ajaran_id', $tahunId)
                        ->where('tingkat', $this->input('tingkat'))
                        ->when($abaikan, fn ($query) => $query->where('id', '!=', $abaikan))
                        ->exists();

                    if (! $adaSaudara && $nama !== $tingkat) {
                        $fail('Satu-satunya kelas tingkat '.$tingkat.' dinamai '.$tingkat.'.');

                        return;
                    }

                    if ($adaSaudara && ($nama === $tingkat || ! preg_match('/^\d[A-Z]$/', $nama) || ! str_starts_with($nama, $tingkat))) {
                        $fail('Kelas ke-2 dst. memakai angka+huruf ('.$tingkat.'A).');
                    }
                },
            ],
            'wali_user_id' => [
                'required',
                'exists:users,id',
                function ($attribute, $value, $fail) use ($tahunId, $abaikan) {
                    $wali = User::find($value);

                    if ($wali === null || $wali->role !== Peran::GURU_KELAS) {
                        $fail('Wali harus Guru Kelas.');

                        return;
                    }

                    if (! $wali->is_active) {
                        $fail('Wali harus akun aktif. Aktifkan dulu atau pilih guru lain.');

                        return;
                    }

                    $sudah = Rombel::where('tahun_ajaran_id', $tahunId)
                        ->where('wali_user_id', $value)
                        ->when($abaikan, fn ($query) => $query->where('id', '!=', $abaikan))
                        ->exists();

                    if ($sudah) {
                        $fail('Guru ini sudah menjadi wali rombel lain di tahun ajaran yang sama.');
                    }
                },
            ],
            'kapasitas' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
