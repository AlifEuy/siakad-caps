<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CpRequest;
use App\Models\Cp;
use App\Models\Mapel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CpController extends Controller
{
    public function index(): View
    {
        return view('admin.cp.index', [
            'cp' => Cp::with('mapel')->orderByDesc('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.cp.create', [
            'mapels' => Mapel::orderBy('nama')->get(),
        ]);
    }

    public function store(CpRequest $request): RedirectResponse
    {
        Cp::create($request->validated());

        return redirect()->route('admin.cp.index')->with('status', 'cp-dibuat');
    }

    public function edit(Cp $cp): View
    {
        return view('admin.cp.edit', [
            'cp' => $cp,
            'mapels' => Mapel::orderBy('nama')->get(),
        ]);
    }

    public function update(CpRequest $request, Cp $cp): RedirectResponse
    {
        $cp->update($request->validated());

        return redirect()->route('admin.cp.index')->with('status', 'cp-diubah');
    }

    public function destroy(Cp $cp): RedirectResponse
    {
        $cp->delete();

        return redirect()->route('admin.cp.index')->with('status', 'cp-dihapus');
    }
}
