<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Kenaikan\EksekusiKenaikan;
use App\Http\Controllers\Controller;
use App\Http\Requests\EksekusiKenaikanRequest;
use App\Models\FinalisasiRapor as Finalisasi;
use App\Models\Rombel;
use App\Queries\KenaikanSidang;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KenaikanController extends Controller
{
    public function index(KenaikanSidang $sidang): View
    {
        $rombels = Rombel::with('tahunAjaran')->orderByDesc('id')->get();

        $ringkasan = $rombels->mapWithKeys(fn (Rombel $rombel) => [
            $rombel->id => $sidang->untukRombel($rombel)['ringkasan'] + ['terkunci' => Finalisasi::terkunci($rombel)],
        ]);

        return view('kenaikan.index', ['rombels' => $rombels, 'ringkasan' => $ringkasan, 'ruteSidang' => 'admin.kenaikan.sidang']);
    }

    public function sidang(Rombel $rombel, KenaikanSidang $sidang): View
    {
        return view('kenaikan.sidang', [
            'rombel' => $rombel->load('tahunAjaran'),
            'sidang' => $sidang->untukRombel($rombel),
            'terkunci' => Finalisasi::terkunci($rombel),
            'targets' => Rombel::with('tahunAjaran')->where('tingkat', $rombel->tingkat + 1)->orderByDesc('id')->get(),
            'bisaEksekusi' => true,
        ]);
    }

    public function eksekusi(Rombel $rombel, EksekusiKenaikanRequest $request, EksekusiKenaikan $aksi): RedirectResponse
    {
        $aksi->handle(
            $rombel,
            $request->input('tujuan_rombel_id') ? (int) $request->input('tujuan_rombel_id') : null,
            $request->input('keputusan', []),
            $request->input('catatan', []),
            $request->input('ikut', []),
            $request->user()
        );

        return redirect()->route('admin.kenaikan.sidang', $rombel)->with('status', 'kenaikan-dieksekusi');
    }
}
