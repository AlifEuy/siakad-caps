<?php

namespace App\Http\Controllers\Guru;

use App\Actions\Catatan\SimpanCatatan;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterCatatanRequest;
use App\Http\Requests\StoreCatatanRequest;
use App\Models\Rombel;
use App\Queries\CatatanGrid;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CatatanController extends Controller
{
    public function index(FilterCatatanRequest $request, CatatanGrid $grid): View
    {
        return view('guru.catatan.index', $grid->data($request->input('rombel_id'), $request->user()));
    }

    public function table(FilterCatatanRequest $request, CatatanGrid $grid): View
    {
        return view('pantau._tabel_catatan', $grid->data($request->input('rombel_id'), $request->user()) + ['mode' => 'input']);
    }

    public function store(StoreCatatanRequest $request, SimpanCatatan $simpan): RedirectResponse
    {
        $simpan->handle(
            Rombel::with('tahunAjaran')->findOrFail($request->input('rombel_id')),
            $request->input('catatan', [])
        );

        return back()->with('status', 'catatan-disimpan');
    }
}
