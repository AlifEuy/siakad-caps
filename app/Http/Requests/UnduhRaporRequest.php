<?php

namespace App\Http\Requests;

use App\Queries\AmpuanGuru;
use App\Support\Peran;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UnduhRaporRequest extends FormRequest
{
    public function __construct(private AmpuanGuru $ampuan)
    {
        parent::__construct();
    }

    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        if ($arsip = $this->route('arsip')) {
            return $arsip->bolehDilihat($user);
        }

        if ($user->role === Peran::ADMIN) {
            return true;
        }

        $siswa = $this->route('siswa');
        $rombel = $this->route('rombel');

        if ($user->role === Peran::ORANG_TUA) {
            return $siswa && (int) $siswa->ortu_user_id === (int) $user->id;
        }

        if ($user->role !== Peran::GURU_KELAS) {
            return false;
        }

        $rombelId = $rombel ? (int) $rombel->id : ($siswa ? (int) $siswa->rombel_id : 0);

        return $rombelId !== 0 && $this->ampuan->bolehRapor($user, $rombelId);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'kertas' => ['sometimes', Rule::in(['A4', 'F4'])],
        ];
    }

    public function ukuranKertas(): string
    {
        return $this->input('kertas', 'A4') === 'F4' ? 'folio' : 'a4';
    }
}
