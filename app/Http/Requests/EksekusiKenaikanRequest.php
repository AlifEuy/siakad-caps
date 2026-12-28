<?php

namespace App\Http\Requests;

use App\Models\FinalisasiRapor;
use App\Models\Kenaikan;
use App\Models\Rombel;
use App\Models\TahunAjaran;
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
            'tujuan' => ['nullable', 'array'],
            'tujuan.*' => ['nullable', 'exists:rombel,id'],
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

                if (! $rombel instanceof Rombel) {
                    return;
                }

                if (! FinalisasiRapor::terkunci($rombel)) {
                    $validator->errors()->add('finalisasi', 'Finalisasi rapor rombel ini dulu sebelum eksekusi.');

                    return;
                }

                $aktif = TahunAjaran::aktif();

                if (! $aktif || $aktif->semester !== TahunAjaran::SEMESTER_GENAP || $aktif->nama !== $rombel->tahunAjaran->nama) {
                    $validator->errors()->add('semester', 'Naik kelas hanya dari semester Genap. Naik semester dulu.');

                    return;
                }

                $identitas = $rombel->tahunAjaran->identitas();
                $parts = explode('/', $identitas->nama);
                $nextNama = count($parts) === 2 ? ((int) $parts[0] + 1).'/'.((int) $parts[1] + 1) : null;
                $tujuanTahun = $nextNama ? TahunAjaran::ganjil()->where('nama', $nextNama)->first() : null;

                if (! $tujuanTahun) {
                    $validator->errors()->add('tahun', "Buat tahun ajaran {$nextNama} Ganjil dulu sebelum eksekusi.");

                    return;
                }

                $ikut = $this->input('ikut', []);

                if (empty($ikut) || ! is_array($ikut) || ! in_array('1', array_values($ikut), true)) {
                    $validator->errors()->add('ikut', 'Pilih minimal satu siswa untuk dieksekusi.');
                }
            },
        ];
    }
}
