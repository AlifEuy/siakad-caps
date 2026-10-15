<?php

namespace App\Http\Requests\Admin;

use App\Models\TahunAjaran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PpdbPeriodeRequest extends FormRequest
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
            'tahun_ajaran_id' => [
                'required',
                'exists:tahun_ajaran,id',
                function ($attribute, $value, $fail) {
                    $tahun = TahunAjaran::find($value);

                    if ($tahun === null || $tahun->semester !== TahunAjaran::SEMESTER_GANJIL) {
                        $fail('Periode mengacu ke tahun ajaran (baris Ganjil).');
                    }
                },
            ],
            'nama' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'kuota' => ['required', 'integer', 'min:1'],
            'kuota_zonasi' => ['required', 'integer', 'min:0'],
            'kuota_afirmasi' => ['required', 'integer', 'min:0'],
            'kuota_pindah' => ['required', 'integer', 'min:0'],
            'usia_minimal_tahun' => ['required', 'integer', 'min:4', 'max:10'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $jumlah = (int) $this->input('kuota_zonasi')
                + (int) $this->input('kuota_afirmasi')
                + (int) $this->input('kuota_pindah');

            if ($jumlah > (int) $this->input('kuota')) {
                $validator->errors()->add('kuota_zonasi', 'Jumlah kuota jalur tidak boleh melebihi kuota total.');
            }
        });
    }
}
