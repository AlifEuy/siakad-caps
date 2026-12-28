<?php

namespace App\Http\Controllers\Guru;

use App\Actions\P5\SimpanNilaiP5;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterP5Request;
use App\Http\Requests\StoreNilaiP5Request;
use App\Models\ProjekP5;
use App\Models\Rombel;
use App\Queries\P5Grid;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class P5Controller extends Controller
{
    public function index(FilterP5Request $request, P5Grid $grid): View
    {
        return view('guru.p5.index', $grid->data($request->input('projek_id'), $request->input('rombel_id'), $request->user()));
    }

    public function table(FilterP5Request $request, P5Grid $grid): View
    {
        return view('pantau._tabel_p5', $grid->data($request->input('projek_id'), $request->input('rombel_id'), $request->user()) + [
            'mode' => 'input',
            'ruteSimpan' => 'guru.p5.store',
        ]);
    }

    public function store(StoreNilaiP5Request $request, SimpanNilaiP5 $simpan): RedirectResponse
    {
        $simpan->handle(
            ProjekP5::findOrFail($request->input('projek_id')),
            Rombel::with('tahunAjaran')->findOrFail($request->input('rombel_id')),
            $request->input('nilai', [])
        );

        return back()->with('status', 'p5-disimpan');
    }
}
