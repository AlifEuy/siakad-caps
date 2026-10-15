<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Nilai\IsiCepat;
use App\Actions\Nilai\RegenerasiDeskripsi;
use App\Actions\Nilai\SimpanNilai;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterNilaiRequest;
use App\Http\Requests\IsiCepatRequest;
use App\Http\Requests\RegenerasiDeskripsiRequest;
use App\Http\Requests\StoreNilaiRequest;
use App\Models\Rombel;
use App\Models\Tp;
use App\Queries\NilaiGrid;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function index(FilterNilaiRequest $request, NilaiGrid $grid): View
    {
        $data = $request->input('tab') === 'leger'
            ? $grid->leger($request->input('mapel_id'), $request->input('rombel_id'))
            : $grid->data($request->input('mapel_id'), $request->input('rombel_id'), $request->input('tp_id'));

        return view('admin.nilai.index', $data + ['tab' => $request->input('tab', 'input')]);
    }

    public function table(FilterNilaiRequest $request, NilaiGrid $grid): View
    {
        $data = $request->input('tab') === 'leger'
            ? $grid->leger($request->input('mapel_id'), $request->input('rombel_id'))
            : $grid->data($request->input('mapel_id'), $request->input('rombel_id'), $request->input('tp_id'));

        return view('admin.nilai._table', $data + ['tab' => $request->input('tab', 'input')]);
    }

    public function tpOptions(FilterNilaiRequest $request): View
    {
        return view('admin.nilai._tp_options', [
            'tps' => Tp::where('mapel_id', $request->input('mapel_id'))->orderBy('fase')->orderBy('urutan')->get(),
        ]);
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

    public function isiCepat(IsiCepatRequest $request, IsiCepat $isi): RedirectResponse
    {
        $terisi = $isi->handle(
            Tp::findOrFail($request->input('tp_id')),
            Rombel::with('tahunAjaran')->findOrFail($request->input('rombel_id')),
            $request->input('sumatif')
        );

        return back()->with('status', "isi-cepat-{$terisi}");
    }

    public function deskripsi(RegenerasiDeskripsiRequest $request, RegenerasiDeskripsi $regenerasi): RedirectResponse
    {
        $terisi = $regenerasi->handle(
            Tp::findOrFail($request->input('tp_id')),
            Rombel::with('tahunAjaran')->findOrFail($request->input('rombel_id'))
        );

        return back()->with('status', "deskripsi-{$terisi}");
    }
}
