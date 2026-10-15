<?php

namespace App\Http\Controllers\Guru;

use App\Actions\Tp\SimpanTp;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterTpRequest;
use App\Http\Requests\TpRequest;
use App\Models\Cp;
use App\Models\Mapel;
use App\Models\Tp;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TpController extends Controller
{
    public function index(FilterTpRequest $request): View
    {
        return view('guru.tp.index', [
            'mapels' => Mapel::orderBy('nama')->get(),
            'dipilih' => $request->input('mapel_id'),
            'tp' => Tp::with(['mapel', 'kktp'])
                ->when($request->input('mapel_id'), fn ($query, $id) => $query->where('mapel_id', $id))
                ->orderBy('mapel_id')
                ->orderBy('fase')
                ->orderBy('urutan')
                ->get(),
            'cp' => Cp::with('mapel')->orderBy('mapel_id')->orderBy('fase')->get(),
        ]);
    }

    public function table(FilterTpRequest $request): View
    {
        return view('guru.tp._table', [
            'tp' => Tp::with(['mapel', 'kktp'])
                ->when($request->input('mapel_id'), fn ($query, $id) => $query->where('mapel_id', $id))
                ->orderBy('mapel_id')
                ->orderBy('fase')
                ->orderBy('urutan')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('guru.tp.create', [
            'mapels' => Mapel::orderBy('nama')->get(),
        ]);
    }

    public function store(TpRequest $request, SimpanTp $simpan): RedirectResponse
    {
        $simpan->handle($request->validated());

        return redirect()->route('guru.tp.index')->with('status', 'tp-dibuat');
    }

    public function edit(Tp $tp): View
    {
        return view('guru.tp.edit', [
            'tp' => $tp->load('kktp'),
            'mapels' => Mapel::orderBy('nama')->get(),
        ]);
    }

    public function update(TpRequest $request, Tp $tp, SimpanTp $simpan): RedirectResponse
    {
        $simpan->handle($request->validated(), $tp);

        return redirect()->route('guru.tp.index')->with('status', 'tp-diubah');
    }

    public function destroy(Tp $tp): RedirectResponse
    {
        $tp->delete();

        return redirect()->route('guru.tp.index')->with('status', 'tp-dihapus');
    }
}
