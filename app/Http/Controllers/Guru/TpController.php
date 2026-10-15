<?php

namespace App\Http\Controllers\Guru;

use App\Actions\Tp\SimpanTp;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterTpRequest;
use App\Http\Requests\TpRequest;
use App\Models\Cp;
use App\Models\Mapel;
use App\Models\Tp;
use App\Queries\AmpuanGuru;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TpController extends Controller
{
    public function index(FilterTpRequest $request, AmpuanGuru $ampuan): View
    {
        $mapelIds = $ampuan->mapelIds($request->user());

        return view('guru.tp.index', [
            'mapels' => Mapel::whereIn('id', $mapelIds)->orderBy('nama')->get(),
            'dipilih' => $request->input('mapel_id'),
            'tp' => Tp::with(['mapel', 'kktp'])
                ->whereIn('mapel_id', $mapelIds)
                ->when($request->input('mapel_id'), fn ($query, $id) => $query->where('mapel_id', $id))
                ->orderBy('mapel_id')
                ->orderBy('fase')
                ->orderBy('urutan')
                ->get(),
            'cp' => Cp::with('mapel')->orderBy('mapel_id')->orderBy('fase')->get(),
        ]);
    }

    public function table(FilterTpRequest $request, AmpuanGuru $ampuan): View
    {
        return view('guru.tp._table', [
            'tp' => Tp::with(['mapel', 'kktp'])
                ->whereIn('mapel_id', $ampuan->mapelIds($request->user()))
                ->when($request->input('mapel_id'), fn ($query, $id) => $query->where('mapel_id', $id))
                ->orderBy('mapel_id')
                ->orderBy('fase')
                ->orderBy('urutan')
                ->get(),
        ]);
    }

    public function create(Request $request, AmpuanGuru $ampuan): View
    {
        return view('guru.tp.create', [
            'mapels' => Mapel::whereIn('id', $ampuan->mapelIds($request->user()))->orderBy('nama')->get(),
        ]);
    }

    public function store(TpRequest $request, SimpanTp $simpan): RedirectResponse
    {
        $simpan->handle($request->validated());

        return redirect()->route('guru.tp.index')->with('status', 'tp-dibuat');
    }

    public function edit(Request $request, Tp $tp, AmpuanGuru $ampuan): View
    {
        abort_unless($ampuan->bolehKelolaTp($request->user(), $tp->mapel_id), 403);

        return view('guru.tp.edit', [
            'tp' => $tp->load('kktp'),
            'mapels' => Mapel::whereIn('id', $ampuan->mapelIds($request->user()))->orderBy('nama')->get(),
        ]);
    }

    public function update(TpRequest $request, Tp $tp, SimpanTp $simpan, AmpuanGuru $ampuan): RedirectResponse
    {
        abort_unless($ampuan->bolehKelolaTp($request->user(), $tp->mapel_id), 403);

        $simpan->handle($request->validated(), $tp);

        return redirect()->route('guru.tp.index')->with('status', 'tp-diubah');
    }

    public function destroy(Request $request, Tp $tp, AmpuanGuru $ampuan): RedirectResponse
    {
        abort_unless($ampuan->bolehKelolaTp($request->user(), $tp->mapel_id), 403);

        $tp->delete();

        return redirect()->route('guru.tp.index')->with('status', 'tp-dihapus');
    }
}
