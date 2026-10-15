<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EkskulRequest;
use App\Models\Ekskul;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EkskulController extends Controller
{
    public function index(): View
    {
        return view('admin.ekskul.index', [
            'ekskuls' => Ekskul::with('pembina')->orderBy('nama')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.ekskul.create', $this->formData());
    }

    public function store(EkskulRequest $request): RedirectResponse
    {
        Ekskul::create($request->validated());

        return redirect()->route('admin.ekskul.index')->with('status', 'ekskul-dibuat');
    }

    public function edit(Ekskul $ekskul): View
    {
        return view('admin.ekskul.edit', $this->formData() + ['ekskul' => $ekskul]);
    }

    public function update(EkskulRequest $request, Ekskul $ekskul): RedirectResponse
    {
        $ekskul->update($request->validated());

        return redirect()->route('admin.ekskul.index')->with('status', 'ekskul-diubah');
    }

    public function destroy(Ekskul $ekskul): RedirectResponse
    {
        $ekskul->delete();

        return redirect()->route('admin.ekskul.index')->with('status', 'ekskul-dihapus');
    }

    private function formData(): array
    {
        return [
            'pembinas' => User::whereIn('role', [Peran::GURU_KELAS, Peran::GURU_MAPEL])->where('is_active', true)->orderBy('name')->get(),
        ];
    }
}
