<?php

namespace App\Http\Requests;

use App\Actions\Nilai\SimpanNilai;
use App\Models\FinalisasiRapor;
use App\Models\Rombel;
use App\Queries\AmpuanGuru;
use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCatatanRequest extends FormRequest
{
    public function __construct(private AmpuanGuru $ampuan)
    {
        parent::__construct();
    }

    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || $user->role !== Peran::GURU_KELAS) {
            return false;
        }

        $rombelId = (int) $this->input('rombel_id');

        if (! $rombelId) {
            return true;
        }

        return $this->ampuan->bolehCatatan($user, $rombelId);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'rombel_id' => ['required', 'exists:rombel,id'],
            'catatan' => ['nullable', 'array'],
            'catatan.*' => ['nullable', 'string'],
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
