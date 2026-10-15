<?php

namespace App\Http\Requests;

use App\Models\FinalisasiRapor;
use App\Models\Kenaikan;
use App\Models\Rombel;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EksekusiKenaikanRequest extends FormRequest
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
            'tujuan_rombel_id' => ['nullable', 'exists:rombel,id'],
            'ikut' => ['nullable', 'array'],
            'keputusan' => ['nullable', 'array'],
            'keputusan.*' => ['required', Rule::in(Kenaikan::KEPUTUSAN)],
            'catatan' => ['nullable', 'array'],
            'catatan.*' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                $rombel = $this->route('rombel');

                if ($rombel instanceof Rombel && ! FinalisasiRapor::terkunci($rombel)) {
                    $validator->errors()->add('finalisasi', 'Finalisasi rapor rombel ini dulu sebelum eksekusi.');
                }
            },
        ];
    }
}
