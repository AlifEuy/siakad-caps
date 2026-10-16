<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengumumanRequest;
use App\Models\Pengumuman;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(): View
    {
        return view('admin.pengumuman.index', [
            'pengumuman' => Pengumuman::terbaru()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pengumuman.create');
    }

    public function store(PengumumanRequest $request): RedirectResponse
    {
        Pengumuman::create($request->validated());

        return redirect()->route('admin.pengumuman.index')->with('status', 'pengumuman-dibuat');
    }

    public function show(Pengumuman $pengumuman): View
    {
        return view('admin.pengumuman.show', ['pengumuman' => $pengumuman]);
    }

    public function edit(Pengumuman $pengumuman): View
    {
        return view('admin.pengumuman.edit', ['pengumuman' => $pengumuman]);
    }

    public function update(PengumumanRequest $request, Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->update($request->validated());

        return redirect()->route('admin.pengumuman.index')->with('status', 'pengumuman-diubah');
    }

    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return redirect()->route('admin.pengumuman.index')->with('status', 'pengumuman-dihapus');
    }
}
