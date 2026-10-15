<?php

namespace App\Http\Requests;

use App\Actions\Nilai\SimpanNilai;
use App\Models\FinalisasiRapor;
use App\Models\Rombel;
use App\Queries\AmpuanGuru;
use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreNilaiEkskulRequest extends FormRequest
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

        $ekskulId = (int) $this->input('ekskul_id');
        $rombelId = (int) $this->input('rombel_id');

        if (! $ekskulId || ! $rombelId) {
            return true;
        }

        return $this->ampuan->bolehInputEkskul($user, $ekskulId, $rombelId);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ekskul_id' => ['required', 'exists:ekskul,id'],
            'rombel_id' => ['required', 'exists:rombel,id'],
            'nilai' => ['nullable', 'array'],
            'nilai.*.predikat' => ['nullable', 'string', 'max:100'],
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
