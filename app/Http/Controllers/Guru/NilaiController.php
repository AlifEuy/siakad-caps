<?php

namespace App\Http\Controllers\Guru;

use App\Actions\Nilai\SimpanNilai;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterNilaiRequest;
use App\Http\Requests\StoreNilaiRequest;
use App\Models\Rombel;
use App\Models\Tp;
use App\Queries\AmpuanGuru;
use App\Queries\NilaiGrid;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function index(FilterNilaiRequest $request, NilaiGrid $grid): View
    {
        $data = $request->input('tab') === 'leger'
            ? $grid->leger($request->input('mapel_id'), $request->input('rombel_id'), $request->user())
            : $grid->data($request->input('mapel_id'), $request->input('rombel_id'), $request->input('tp_id'), $request->user());

        return view('guru.nilai.index', $data + ['tab' => $request->input('tab', 'input')]);
    }

    public function table(FilterNilaiRequest $request, NilaiGrid $grid): View
    {
        $data = $request->input('tab') === 'leger'
            ? $grid->leger($request->input('mapel_id'), $request->input('rombel_id'), $request->user())
            : $grid->data($request->input('mapel_id'), $request->input('rombel_id'), $request->input('tp_id'), $request->user());

        return view('guru.nilai._table', $data + ['tab' => $request->input('tab', 'input')]);
    }

    public function tpOptions(FilterNilaiRequest $request, AmpuanGuru $ampuan): View
    {
        $mapelId = (int) $request->input('mapel_id');
        $tps = $mapelId && $ampuan->bolehKelolaTp($request->user(), $mapelId)
            ? Tp::where('mapel_id', $mapelId)->orderBy('fase')->orderBy('urutan')->get()
            : collect();

        return view('guru.nilai._tp_options', ['tps' => $tps]);
    }

    public function store(StoreNilaiRequest $request, SimpanNilai $simpan): RedirectResponse
    {
        $simpan->handle(
            Tp::findOrFail($request->input('tp_id')),
            Rombel::with('tahunAjaran')->findOrFail($request->input('rombel_id')),
            $request->input('nilai', [])
        );

        return back()->with('status', 'nilai-disimpan');
    }
}
