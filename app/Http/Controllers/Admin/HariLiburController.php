<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Libur\SimpanHariLibur;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HariLiburRequest;
use App\Models\HariLibur;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HariLiburController extends Controller
{
    public function index(): View
    {
        return view('admin.hari-libur.index', [
            'libur' => HariLibur::orderBy('tanggal')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.hari-libur.create');
    }

    public function store(HariLiburRequest $request, SimpanHariLibur $simpan): RedirectResponse
    {
        $hasil = $simpan->handle(
            $request->input('keterangan'),
            $request->input('tanggal'),
            $request->input('tanggal_selesai')
        );

        $pesan = "{$hasil['disimpan']} tanggal disimpan";

        if ($hasil['dilewati'] > 0) {
            $pesan .= ", {$hasil['dilewati']} sudah ada sehingga dilewati";
        }

        return redirect()->route('admin.hari-libur.index')->with('status', $pesan);
    }

    public function edit(HariLibur $hariLibur): View
    {
        return view('admin.hari-libur.edit', ['libur' => $hariLibur]);
    }

    public function update(HariLiburRequest $request, HariLibur $hariLibur): RedirectResponse
    {
        $hariLibur->update($request->safe()->only(['keterangan', 'tanggal']));

        return redirect()->route('admin.hari-libur.index')->with('status', 'libur-diubah');
    }

    public function destroy(HariLibur $hariLibur): RedirectResponse
    {
        $hariLibur->delete();

        return redirect()->route('admin.hari-libur.index')->with('status', 'libur-dihapus');
    }
}
