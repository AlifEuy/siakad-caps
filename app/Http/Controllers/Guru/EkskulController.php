<?php

namespace App\Http\Controllers\Guru;

use App\Actions\Ekskul\SimpanNilaiEkskul;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterEkskulRequest;
use App\Http\Requests\StoreNilaiEkskulRequest;
use App\Models\Ekskul;
use App\Models\Rombel;
use App\Queries\EkskulGrid;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EkskulController extends Controller
{
    public function index(FilterEkskulRequest $request, EkskulGrid $grid): View
    {
        return view('guru.ekskul.index', $grid->data($request->input('ekskul_id'), $request->input('rombel_id'), $request->user()));
    }

    public function table(FilterEkskulRequest $request, EkskulGrid $grid): View
    {
        return view('pantau._tabel_ekskul', $grid->data($request->input('ekskul_id'), $request->input('rombel_id'), $request->user()) + [
            'mode' => 'input',
            'ruteSimpan' => 'guru.ekskul.store',
        ]);
    }

    public function store(StoreNilaiEkskulRequest $request, SimpanNilaiEkskul $simpan): RedirectResponse
    {
        $simpan->handle(
            Ekskul::findOrFail($request->input('ekskul_id')),
            Rombel::with('tahunAjaran')->findOrFail($request->input('rombel_id')),
            $request->input('nilai', [])
        );

        return back()->with('status', 'ekskul-disimpan');
    }
}
