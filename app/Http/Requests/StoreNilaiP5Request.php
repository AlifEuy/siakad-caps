<?php

namespace App\Http\Requests;

use App\Actions\Nilai\SimpanNilai;
use App\Models\FinalisasiRapor;
use App\Models\NilaiP5;
use App\Models\Rombel;
use App\Queries\AmpuanGuru;
use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNilaiP5Request extends FormRequest
{
    public function __construct(private AmpuanGuru $ampuan)
    {
        parent::__construct();
    }

    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || ! in_array($user->role, [Peran::GURU_KELAS, Peran::GURU_MAPEL], true)) {
            return false;
        }

        $projekId = (int) $this->input('projek_id');
        $rombelId = (int) $this->input('rombel_id');

        if (! $projekId || ! $rombelId) {
            return true;
        }

        return $this->ampuan->bolehInputP5($user, $projekId, $rombelId);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'projek_id' => ['required', 'exists:projek_p5,id'],
            'rombel_id' => ['required', 'exists:rombel,id'],
            'nilai' => ['nullable', 'array'],
            'nilai.*.predikat' => ['nullable', Rule::in(array_keys(NilaiP5::PREDIKAT))],
            'nilai.*.deskripsi' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                $rombel = Rombel::with('tahunAjaran')->find($this->input('rombel_id'));

                if ($rombel && FinalisasiRapor::terkunci($rombel)) {
                    $validator->errors()->add('kunci', 'Rapor sudah difinalisasi.');

                    return;
                }

                if ($rombel && ! SimpanNilai::bolehIsi($rombel)) {
                    $validator->errors()->add('kunci', 'Nilai periode ini sudah dikunci.');
                }
            },
        ];
    }
}
