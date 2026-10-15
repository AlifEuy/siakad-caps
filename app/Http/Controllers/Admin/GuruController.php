<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GuruRequest;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GuruController extends Controller
{
    public function index(): View
    {
        return view('admin.guru.index', [
            'guru' => User::whereIn('role', [Peran::GURU_KELAS, Peran::GURU_MAPEL])->orderBy('name')->get(),
        ]);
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
