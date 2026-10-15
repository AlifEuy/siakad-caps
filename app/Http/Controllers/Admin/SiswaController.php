<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiswaRequest;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(): View
    {
        return view('admin.siswa.index', [
            'siswa' => Siswa::with(['rombel', 'orangTua'])->orderBy('nama')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.siswa.create', [
            'rombel' => Rombel::with('tahunAjaran')->orderByDesc('id')->get(),
            'ortu' => User::where('role', Peran::ORANG_TUA)->orderBy('name')->get(),
        ]);
    }

    public function store(SiswaRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            Siswa::create([
                ...$request->safe()->except(['ortu_nama', 'ortu_username', 'ortu_email', 'ortu_password', 'ortu_password_confirmation']),
                'ortu_user_id' => $this->ortuId($request),
            ]);
        });

        return redirect()->route('admin.siswa.index')->with('status', 'siswa-dibuat');
    }

    public function edit(Siswa $siswa): View
    {
        return view('admin.siswa.edit', [
            'siswa' => $siswa,
            'rombel' => Rombel::with('tahunAjaran')->orderByDesc('id')->get(),
            'ortu' => User::where('role', Peran::ORANG_TUA)->orderBy('name')->get(),
        ]);
    }

    public function update(SiswaRequest $request, Siswa $siswa): RedirectResponse
    {
        DB::transaction(function () use ($request, $siswa) {
            $siswa->update([
                ...$request->safe()->except(['ortu_nama', 'ortu_username', 'ortu_email', 'ortu_password', 'ortu_password_confirmation']),
                'ortu_user_id' => $this->ortuId($request, $siswa),
            ]);
        });

        return redirect()->route('admin.siswa.index')->with('status', 'siswa-diubah');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->delete();

        return redirect()->route('admin.siswa.index')->with('status', 'siswa-dihapus');
    }

    private function ortuId(SiswaRequest $request, ?Siswa $siswa = null): ?int
    {
        if ($request->filled('ortu_user_id')) {
            return (int) $request->input('ortu_user_id');
        }

        if ($siswa !== null) {
            return null;
        }

        $ortu = User::create([
            'name' => $request->input('ortu_nama'),
            'username' => $request->input('ortu_username'),
            'email' => $request->input('ortu_email'),
            'password' => $request->input('ortu_password'),
            'role' => Peran::ORANG_TUA,
        ]);

        return $ortu->id;
    }
}
