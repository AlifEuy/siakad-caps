<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use App\Queries\AmpuanGuru;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GantiWaliRequest extends FormRequest
{
    public function __construct(private AmpuanGuru $ampuan)
    {
        parent::__construct();
    }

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
            'wali' => ['required', 'array'],
            'wali.*' => ['required', 'string'],
            'baru' => ['nullable', 'array'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                $guru = $this->route('guru');

                foreach ($guru->rombelDiwalikan()->get() as $rombel) {
                    $pilihan = $this->input("wali.{$rombel->id}");

                    if ($pilihan === 'baru') {
                        $this->validasiBaru($validator, $rombel->id);

                        continue;
                    }

                    if (! $this->ampuan->calonWali($rombel, $guru->id)->contains('id', (int) $pilihan)) {
                        $validator->errors()->add("wali.{$rombel->id}", 'Pengganti tidak memenuhi syarat.');
                    }
                }
            },
        ];
    }

    private function validasiBaru($validator, int $rombelId): void
    {
        $isi = $this->input("baru.{$rombelId}", []);

        foreach (['nama' => 'Nama', 'username' => 'Username', 'email' => 'Email', 'password' => 'Kata sandi'] as $field => $label) {
            if (trim((string) ($isi[$field] ?? '')) === '') {
                $validator->errors()->add("baru.{$rombelId}.{$field}", "{$label} guru baru wajib diisi.");
            }
        }

        if (($isi['username'] ?? '') !== '' && User::where('username', $isi['username'])->exists()) {
            $validator->errors()->add("baru.{$rombelId}.username", 'Username sudah dipakai.');
        }

        if (($isi['email'] ?? '') !== '' && ! filter_var($isi['email'], FILTER_VALIDATE_EMAIL)) {
            $validator->errors()->add("baru.{$rombelId}.email", 'Email tidak valid.');
        } elseif (($isi['email'] ?? '') !== '' && User::where('email', $isi['email'])->exists()) {
            $validator->errors()->add("baru.{$rombelId}.email", 'Email sudah dipakai.');
        }

        if (($isi['password'] ?? '') !== '' && (mb_strlen($isi['password']) < 8 || ($isi['password'] ?? '') !== ($isi['password_confirmation'] ?? ''))) {
            $validator->errors()->add("baru.{$rombelId}.password", 'Kata sandi minimal 8 karakter dan harus dikonfirmasi.');
        }
    }
}
