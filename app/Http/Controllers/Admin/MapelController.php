<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MapelRequest;
use App\Models\Mapel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MapelController extends Controller
{
    public function index(): View
    {
        return view('admin.mapel.index', [
            'mapel' => Mapel::orderBy('nama')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.mapel.create');
    }

    public function store(MapelRequest $request): RedirectResponse
    {
        Mapel::create($request->validated());

        return redirect()->route('admin.mapel.index')->with('status', 'mapel-dibuat');
    }

    public function edit(Mapel $mapel): View
    {
        return view('admin.mapel.edit', ['mapel' => $mapel]);
    }

    public function update(MapelRequest $request, Mapel $mapel): RedirectResponse
    {
        $mapel->update($request->validated());

        return redirect()->route('admin.mapel.index')->with('status', 'mapel-diubah');
    }

    public function destroy(Mapel $mapel): RedirectResponse
    {
        $mapel->delete();

        return redirect()->route('admin.mapel.index')->with('status', 'mapel-dihapus');
    }
}
