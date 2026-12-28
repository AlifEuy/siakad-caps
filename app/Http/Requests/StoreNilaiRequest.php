<?php

namespace App\Http\Requests;

use App\Actions\Nilai\SimpanNilai;
use App\Models\FinalisasiRapor;
use App\Models\Rombel;
use App\Models\Tp;
use App\Queries\AmpuanGuru;
use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreNilaiRequest extends FormRequest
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

        $tp = Tp::find($this->input('tp_id'));
        $rombelId = (int) $this->input('rombel_id');

        if (! $tp || ! $rombelId) {
            return true;
        }

        return $this->ampuan->bolehInput($user, $tp->mapel_id, $rombelId);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tp_id' => ['required', 'exists:tp,id'],
            'rombel_id' => ['required', 'exists:rombel,id'],
            'nilai' => ['nullable', 'array'],
            'nilai.*.formatif' => ['nullable', 'integer', 'min:0', 'max:100'],
            'nilai.*.sumatif' => ['nullable', 'integer', 'min:0', 'max:100'],
            'nilai.*.deskripsi' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                $rombel = Rombel::with('tahunAjaran')->find($this->input('rombel_id'));
                $tp = Tp::find($this->input('tp_id'));

                if ($rombel && $tp && $tp->fase !== Tp::faseUntukTingkat($rombel->tingkat)) {
                    $validator->errors()->add('tp_id', 'Fase TP tidak sesuai dengan tingkat rombel.');
                }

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
