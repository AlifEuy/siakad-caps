<?php

namespace App\Http\Controllers;

use App\Actions\Dashboard\BuildAdminDashboard;
use App\Actions\Dashboard\BuildMapelDashboard;
use App\Actions\Dashboard\BuildWaliDashboard;
use App\Support\Peran;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(
        BuildAdminDashboard $admin,
        BuildWaliDashboard $wali,
        BuildMapelDashboard $mapel,
    ): View|RedirectResponse {
        $user = auth()->user();

        return match ($user->role) {
            Peran::ADMIN => view('dashboard.admin', $admin->handle()),
            Peran::GURU_KELAS => view('dashboard.guru_kelas', $wali->handle($user)),
            Peran::GURU_MAPEL => view('dashboard.guru_mapel', $mapel->handle($user)),
            Peran::ORANG_TUA => redirect()->route('orang-tua.beranda'),
            default => view('dashboard.orang_tua'),
        };
    }
}
