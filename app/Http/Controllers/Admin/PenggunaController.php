<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PenggunaPasswordRequest;
use App\Http\Requests\Admin\PenggunaStatusRequest;
use App\Http\Requests\Admin\PenggunaStoreRequest;
use App\Http\Requests\Admin\PenggunaUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        return view('admin.pengguna.index', [
            'pengguna' => User::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pengguna.create');
    }

    public function store(PenggunaStoreRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()->route('admin.pengguna.index')->with('status', 'pengguna-dibuat');
    }

    public function edit(User $pengguna): View
    {
        return view('admin.pengguna.edit', ['pengguna' => $pengguna]);
    }

    public function update(PenggunaUpdateRequest $request, User $pengguna): RedirectResponse
    {
        $pengguna->update($request->validated());

        return redirect()->route('admin.pengguna.index')->with('status', 'pengguna-diubah');
    }

    public function updatePassword(PenggunaPasswordRequest $request, User $pengguna): RedirectResponse
    {
        $pengguna->update($request->validated());

        return back()->with('status', 'password-direset');
    }

    public function updateStatus(PenggunaStatusRequest $request, User $pengguna): RedirectResponse
    {
        $pengguna->update($request->validated());

        return back()->with('status', 'status-diubah');
    }
}
