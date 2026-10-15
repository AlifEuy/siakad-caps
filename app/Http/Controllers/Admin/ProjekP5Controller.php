<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjekP5Request;
use App\Models\ProjekP5;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjekP5Controller extends Controller
{
    public function index(): View
    {
        return view('admin.p5.index', [
            'projek' => ProjekP5::with(['tahunAjaran', 'pembina'])->orderByDesc('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.p5.create', $this->formData());
    }

    public function store(ProjekP5Request $request): RedirectResponse
    {
        ProjekP5::create($request->validated());

        return redirect()->route('admin.p5.index')->with('status', 'p5-dibuat');
    }

    public function edit(ProjekP5 $projek): View
    {
        return view('admin.p5.edit', $this->formData() + ['projek' => $projek]);
    }

    public function update(ProjekP5Request $request, ProjekP5 $projek): RedirectResponse
    {
        $projek->update($request->validated());

        return redirect()->route('admin.p5.index')->with('status', 'p5-diubah');
    }

    public function destroy(ProjekP5 $projek): RedirectResponse
    {
        $projek->delete();

        return redirect()->route('admin.p5.index')->with('status', 'p5-dihapus');
    }

    private function formData(): array
    {
        return [
            'tahunAktif' => TahunAjaran::aktif() ?? TahunAjaran::orderByDesc('id')->first(),
            'tahuns' => TahunAjaran::orderByDesc('id')->get(),
            'pembinas' => User::whereIn('role', [Peran::GURU_KELAS, Peran::GURU_MAPEL])->where('is_active', true)->orderBy('name')->get(),
        ];
    }
}
