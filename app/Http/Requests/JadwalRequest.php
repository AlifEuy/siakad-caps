<?php

namespace App\Http\Requests;

use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Pengaturan;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JadwalRequest extends FormRequest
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
        $abaikan = $this->route('jadwal')?->id;
        $libur = Pengaturan::current()->hari_libur ?? 'minggu';

        return [
            'tahun_ajaran_id' => [
                'required',
                'exists:tahun_ajaran,id',
                function ($attribute, $value, $fail) {
                    $tahun = TahunAjaran::find($value);
                    $rombel = Rombel::find($this->input('rombel_id'));

                    if (! $tahun || ! $rombel) {
                        return;
                    }

                    if ($tahun->semester !== TahunAjaran::SEMESTER_GANJIL || $tahun->id !== $rombel->tahun_ajaran_id) {
                        $fail('Jadwal harus memakai tahun ajaran (Ganjil) milik rombel.');
                    }
                },
            ],
            'rombel_id' => [
                'required',
                'exists:rombel,id',
                function ($attribute, $value, $fail) {
                    $rombel = Rombel::with('tahunAjaran')->find($value);
                    $tahun = TahunAjaran::find($this->input('tahun_ajaran_id'));

                    if ($rombel && $tahun && $tahun->identitas()->id !== $rombel->tahunAjaran->identitas()->id) {
                        $fail('Rombel tidak berada di periode ini.');
                    }
                },
            ],
            'hari' => [
                'required',
                Rule::in(Jadwal::HARI),
                function ($attribute, $value, $fail) use ($libur) {
                    if ($value === $libur || $value === 'minggu') {
                        $fail('Hari libur tidak bisa dijadwalkan.');
                    }
                },
            ],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'jenis' => ['required', Rule::in(Jadwal::JENIS)],
            'mapel_id' => [
                Rule::requiredIf($this->input('jenis') === 'mapel'),
                Rule::excludeIf($this->input('jenis') !== 'mapel'),
                'nullable',
                'exists:mapel,id',
                function ($attribute, $value, $fail) {
                    if (! $value) {
                        return;
                    }
                    $rombel = Rombel::find($this->input('rombel_id'));
                    $mapel = Mapel::find($value);

                    if ($rombel && $mapel && ! $mapel->berlakuUntukTingkat($rombel->tingkat)) {
                        $fail('Mapel tidak berlaku untuk tingkat rombel ini.');
                    }
                },
            ],
            'kegiatan' => [
                Rule::requiredIf($this->input('jenis') === 'custom'),
                Rule::excludeIf($this->input('jenis') !== 'custom'),
                'nullable',
                'string',
                'max:50',
            ],
            'pengajar_user_id' => [
                Rule::requiredIf($this->input('jenis') === 'mapel'),
                'nullable',
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    if (! $value) {
                        return;
                    }
                    $pengajar = User::find($value);

                    if ($pengajar === null || ! in_array($pengajar->role, [Peran::GURU_KELAS, Peran::GURU_MAPEL], true)) {
                        $fail('Pengajar harus Guru Kelas atau Guru Mapel.');
                    } elseif (! $pengajar->is_active) {
                        $fail('Pengajar harus akun aktif. Aktifkan dulu atau pilih guru lain.');
                    }
                },
                function ($attribute, $value, $fail) use ($abaikan) {
                    if (! $value) {
                        return;
                    }

                    $bentrok = Jadwal::where('tahun_ajaran_id', $this->input('tahun_ajaran_id'))
                        ->where('hari', $this->input('hari'))
                        ->where('pengajar_user_id', $value)
                        ->where('jam_mulai', '<', $this->input('jam_selesai'))
                        ->where('jam_selesai', '>', $this->input('jam_mulai'))
                        ->when($abaikan, fn ($query) => $query->where('id', '!=', $abaikan))
                        ->exists();

                    if ($bentrok) {
                        $fail('Pengajar sudah mengajar di rentang waktu ini.');
                    }
                },
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $bentrok = Jadwal::where('tahun_ajaran_id', $this->input('tahun_ajaran_id'))
                ->where('rombel_id', $this->input('rombel_id'))
                ->where('hari', $this->input('hari'))
                ->where('jam_mulai', '<', $this->input('jam_selesai'))
                ->where('jam_selesai', '>', $this->input('jam_mulai'));

            if ($this->route('jadwal')) {
                $bentrok->where('id', '!=', $this->route('jadwal')->id);
            }

            if ($bentrok->exists()) {
                $validator->errors()->add('jam_mulai', 'Rentang waktu bertabrakan dengan jadwal lain di rombel ini.');
            }
        });
    }
}
