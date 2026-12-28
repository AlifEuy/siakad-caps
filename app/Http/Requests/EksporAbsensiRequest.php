<?php

namespace App\Http\Requests;

use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EksporAbsensiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, [Peran::ADMIN, Peran::GURU_KELAS], true);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'rombel_id' => [
                $this->user()?->role === Peran::ADMIN ? 'nullable' : 'required',
                'integer', 'exists:rombel,id',
            ],
            'mulai' => ['required', 'date_format:Y-m-d'],
            'selesai' => ['required', 'date_format:Y-m-d', 'after_or_equal:mulai'],
            'format' => ['required', Rule::in(['pdf', 'csv', 'xlsx'])],
        ];
    }

    public function attributes(): array
    {
        return [
            'rombel_id' => 'rombel',
            'mulai' => 'tanggal mulai',
            'selesai' => 'tanggal selesai',
            'format' => 'format laporan',
        ];
    }
}
