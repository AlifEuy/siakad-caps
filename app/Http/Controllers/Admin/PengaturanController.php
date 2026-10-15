<?php

namespace App\Http\Controllers\Admin;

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

    public function update(PengaturanRequest $request): RedirectResponse
    {
        $pengaturan = Pengaturan::current();
        $data = $request->validated();
        unset($data['logo']);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('logo', 'public');
        }

        $pengaturan->update($data);

        return redirect()->route('admin.pengaturan.show')->with('status', 'pengaturan-disimpan');
    }
}
