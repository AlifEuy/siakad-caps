<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Berkas\SimpanGambarWebp;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengaturanRequest;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function show(): View
    {
        return view('admin.pengaturan.show', [
            'pengaturan' => Pengaturan::current(),
        ]);
    }

    public function update(PengaturanRequest $request, SimpanGambarWebp $gambar): RedirectResponse
    {
        $pengaturan = Pengaturan::current();
        $data = $request->validated();
        unset($data['logo']);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $gambar->handle($request->file('logo'), 'logo', 512, 90, 'transparan', 'logo');
        }

        $pengaturan->update($data);

        return redirect()->route('admin.pengaturan.show')->with('status', 'pengaturan-disimpan');
    }
}
