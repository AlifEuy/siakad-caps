<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FilterNilaiRequest;
use App\Models\Tp;
use App\Queries\NilaiGrid;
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
}
