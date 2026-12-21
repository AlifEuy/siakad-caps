<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PengaturanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'jam_masuk' => $this->rapikanWaktu($this->input('jam_masuk')),
            'jam_pulang' => $this->rapikanWaktu($this->input('jam_pulang')),
        ]);
    }

    /**
     * MySQL menyimpan kolom time dengan detik ("13:00:00"); form mengirim
     * kembali nilai mentah itu ketika admin mengubah field lain. Rapikan ke "H:i".
     */
    private function rapikanWaktu(mixed $nilai): ?string
    {
        $nilai = trim((string) $nilai);

        if ($nilai === '') {
            return null;
        }

        if (preg_match('/^(\d{2}:\d{2})(?::\d{2})?$/', $nilai, $potongan) === 1) {
            return $potongan[1];
        }

        return $nilai;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_sekolah' => ['required', 'string', 'max:255'],
            'npsn' => ['nullable', 'digits:8'],
            'alamat' => ['nullable', 'string'],
            'kepala_sekolah' => ['nullable', 'string', 'max:255'],
            'pemerintah' => ['nullable', 'string', 'max:60'],
            'dinas_pendidikan' => ['nullable', 'string', 'max:60'],
            'kota' => ['nullable', 'string', 'max:60'],
            'nip_kepala_sekolah' => ['nullable', 'string', 'max:30'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'hari_libur' => ['required', 'in:senin,selasa,rabu,kamis,jumat,sabtu,minggu'],
            'jam_masuk' => ['nullable', 'date_format:H:i'],
            'jam_pulang' => ['nullable', 'date_format:H:i', 'after:jam_masuk'],
        ];
    }
}
