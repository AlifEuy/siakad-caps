<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(Request $request): View
    {
        return view('guru.pengumuman.index', [
            'pengumuman' => Pengumuman::tayang()->untukPeran($request->user()->role)->terbaru()->get(),
        ]);
    }

    public function show(Request $request, Pengumuman $pengumuman): View
    {
        abort_unless(
            Pengumuman::tayang()->untukPeran($request->user()->role)->whereKey($pengumuman->id)->exists(),
            404
        );

        return view('guru.pengumuman.show', ['pengumuman' => $pengumuman]);
    }
}
