<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FilterCatatanRequest;
use App\Http\Requests\FilterEkskulRequest;
use App\Http\Requests\FilterP5Request;
use App\Queries\CatatanGrid;
use App\Queries\EkskulGrid;
use App\Queries\P5Grid;
use Illuminate\View\View;

class PantauController extends Controller
{
    public function p5(FilterP5Request $request, P5Grid $grid): View
    {
        return view('admin.pantau.p5', $grid->data($request->input('projek_id'), $request->input('rombel_id')));
    }

    public function p5Tabel(FilterP5Request $request, P5Grid $grid): View
    {
        return view('pantau._tabel_p5', $grid->data($request->input('projek_id'), $request->input('rombel_id')) + ['mode' => 'pantau']);
    }

    public function ekskul(FilterEkskulRequest $request, EkskulGrid $grid): View
    {
        return view('admin.pantau.ekskul', $grid->data($request->input('ekskul_id'), $request->input('rombel_id')));
    }

    public function ekskulTabel(FilterEkskulRequest $request, EkskulGrid $grid): View
    {
        return view('pantau._tabel_ekskul', $grid->data($request->input('ekskul_id'), $request->input('rombel_id')) + ['mode' => 'pantau']);
    }

    public function catatan(FilterCatatanRequest $request, CatatanGrid $grid): View
    {
        return view('admin.pantau.catatan', $grid->data($request->input('rombel_id')));
    }

    public function catatanTabel(FilterCatatanRequest $request, CatatanGrid $grid): View
    {
        return view('pantau._tabel_catatan', $grid->data($request->input('rombel_id')) + ['mode' => 'pantau']);
    }
}
