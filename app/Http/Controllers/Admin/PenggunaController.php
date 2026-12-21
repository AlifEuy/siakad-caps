<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PenggunaPasswordRequest;
use App\Http\Requests\Admin\PenggunaStoreRequest;
use App\Http\Requests\Admin\PenggunaUpdateRequest;
use App\Http\Requests\FilterPenggunaRequest;
use App\Models\User;
use App\Queries\PenggunaGrid;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(FilterPenggunaRequest $request, PenggunaGrid $grid): View
    {
        return view('admin.pengguna.index', $grid->data(
            $request->input('peran'),
            $request->input('status')
        ) + [
            'filter' => $request->only(['peran', 'status']),
        ]);
    }

    public function table(FilterPenggunaRequest $request, PenggunaGrid $grid): View
    {
        return view('admin.pengguna._table', $grid->data(
            $request->input('peran'),
            $request->input('status')
        ));
    }

    public function create(): View
    {
        return view('admin.pengguna.create');
    }

    public function store(PenggunaStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $generated = null;

        if (empty($data['password'])) {
            $generated = Str::random(10);
            $data['password'] = $generated;
        }

        User::create($data);

        if ($generated !== null) {
            return redirect()->route('admin.pengguna.index')->with('status', 'pengguna-dibuat')->with('kredensial', [
                'username' => $data['username'],
                'password' => $generated,
            ]);
        }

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

    public function passwordForm(User $pengguna): View
    {
        return view('admin.pengguna.password', ['pengguna' => $pengguna]);
    }

    public function updatePassword(PenggunaPasswordRequest $request, User $pengguna): RedirectResponse
    {
        $password = $request->input('password');

        $pengguna->update(['password' => $password]);

        return redirect()->route('admin.pengguna.index')->with('status', 'password-direset')->with('kredensial', [
            'username' => $pengguna->username,
            'password' => $password,
        ]);
    }
}