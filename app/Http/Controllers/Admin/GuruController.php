<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Guru\SimpanWaliPengganti;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GantiWaliRequest;
use App\Http\Requests\Admin\GuruRequest;
use App\Http\Requests\Admin\PenggunaStatusRequest;
use App\Http\Requests\FilterGuruRequest;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Queries\AmpuanGuru;
use App\Queries\GuruGrid;
use App\Support\Peran;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GuruController extends Controller
{
    public function index(FilterGuruRequest $request, GuruGrid $grid): View
    {
        return view('admin.guru.index', $grid->data(
            $request->input('tipe'),
            $request->input('status'),
            $this->tahunId($request)
        ) + [
            'tahuns' => TahunAjaran::ganjil()->orderByDesc('nama')->get(),
            'filter' => $request->only(['tipe', 'status', 'tahun_ajaran_id']),
        ]);
    }

    public function table(FilterGuruRequest $request, GuruGrid $grid): View
    {
        return view('admin.guru._table', $grid->data(
            $request->input('tipe'),
            $request->input('status'),
            $this->tahunId($request)
        ));
    }

    private function tahunId(FilterGuruRequest $request): ?int
    {
        $diminta = $request->input('tahun_ajaran_id');

        return $diminta ? TahunAjaran::find($diminta)?->identitas()->id : null;
    }

    public function create(): View
    {
        return view('admin.guru.create');
    }

    public function store(GuruRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()->route('admin.guru.index')->with('status', 'guru-dibuat');
    }

    public function edit(User $guru): View
    {
        abort_unless(in_array($guru->role, [Peran::GURU_KELAS, Peran::GURU_MAPEL], true), 404);

        return view('admin.guru.edit', ['guru' => $guru]);
    }

    public function update(GuruRequest $request, User $guru): RedirectResponse
    {
        abort_unless(in_array($guru->role, [Peran::GURU_KELAS, Peran::GURU_MAPEL], true), 404);

        $guru->update($request->validated());

        return redirect()->route('admin.guru.index')->with('status', 'guru-diubah');
    }

    public function updateStatus(PenggunaStatusRequest $request, User $guru): RedirectResponse
    {
        abort_unless(in_array($guru->role, [Peran::GURU_KELAS, Peran::GURU_MAPEL], true), 404);

        $guru->update(['is_active' => $request->boolean('is_active')]);

        if (! $guru->is_active && $guru->rombelDiwalikan()->exists()) {
            return redirect()->route('admin.guru.ganti-wali', $guru)->with('status', 'guru-dinonaktifkan');
        }

        return back()->with('status', $guru->is_active ? 'guru-diaktifkan' : 'guru-dinonaktifkan');
    }

    public function gantiWali(User $guru, AmpuanGuru $ampuan): View
    {
        abort_unless(in_array($guru->role, [Peran::GURU_KELAS, Peran::GURU_MAPEL], true), 404);

        $rombels = $guru->rombelDiwalikan()->with('tahunAjaran')->orderByDesc('id')->get();
        $calon = $rombels->mapWithKeys(fn (Rombel $rombel) => [$rombel->id => $ampuan->calonWali($rombel, $guru->id)]);

        return view('admin.guru.ganti-wali', ['guru' => $guru, 'rombels' => $rombels, 'calon' => $calon]);
    }

    public function simpanWali(GantiWaliRequest $request, User $guru, SimpanWaliPengganti $aksi): RedirectResponse
    {
        abort_unless(in_array($guru->role, [Peran::GURU_KELAS, Peran::GURU_MAPEL], true), 404);

        $aksi->handle($guru, $request->input('wali', []), $request->input('baru', []));

        return redirect()->route('admin.guru.index')->with('status', 'wali-diganti');
    }

    public function destroy(User $guru): RedirectResponse
    {
        abort_unless(in_array($guru->role, [Peran::GURU_KELAS, Peran::GURU_MAPEL], true), 404);

        if ($guru->rombelDiwalikan()->exists()) {
            return back()->withErrors(['guru' => 'Guru ini menjadi wali rombel sehingga tidak bisa dihapus.']);
        }

        $guru->delete();

        return redirect()->route('admin.guru.index')->with('status', 'guru-dihapus');
    }
}
