<?php

namespace App\Http\Requests;

use App\Models\Mapel;
use App\Models\Tp;
use App\Queries\AmpuanGuru;
use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TpRequest extends FormRequest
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
            'mapel_id' => ['required', 'exists:mapel,id'],
            'fase' => [
                'required',
                Rule::in(Tp::FASE),
                function ($attribute, $value, $fail) {
                    $mapel = Mapel::find($this->input('mapel_id'));

                    if ($mapel && ! Tp::faseCocok($value, $mapel)) {
                        $fail('Fase tidak masuk rentang tingkat mapel ini.');
                    }
                },
            ],
            'urutan' => ['required', 'integer', 'min:1'],
            'kompetensi' => ['required', 'string'],
            'lingkup_materi' => ['nullable', 'string'],
            'ambang' => ['required', 'integer', 'min:0', 'max:100'],
            'perlu_bimbingan' => ['required', 'string'],
            'cukup' => ['required', 'string'],
            'baik' => ['required', 'string'],
            'sangat_baik' => ['required', 'string'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                $user = $this->user();

                if (! $user || $user->role === Peran::ADMIN) {
                    return;
                }

                if (! $this->ampuan->bolehKelolaTp($user, (int) $this->input('mapel_id'))) {
                    $validator->errors()->add('mapel_id', 'Anda tidak mengampu mapel ini.');
                }
            },
        ];
    }
}
