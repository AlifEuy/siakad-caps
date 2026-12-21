<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\FinalisasiRapor as Finalisasi;
use App\Models\Rombel;
use App\Queries\AmpuanGuru;
use App\Queries\KenaikanSidang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KenaikanController extends Controller
{
    public function index(Request $request, AmpuanGuru $ampuan, KenaikanSidang $sidang): View|\Illuminate\Http\RedirectResponse
    {
        $rombels = Rombel::with('tahunAjaran')
            ->whereIn('id', $ampuan->rombelRaporIds($request->user()))
            ->orderByDesc('id')
            ->get();

        if ($rombels->count() === 1) {
            return redirect()->route('guru.kenaikan.sidang', $rombels->first());
        }

        $ringkasan = $rombels->mapWithKeys(fn (Rombel $rombel) => [
            $rombel->id => $sidang->untukRombel($rombel)['ringkasan'],
        ]);

        return view('kenaikan.index', ['rombels' => $rombels, 'ringkasan' => $ringkasan, 'ruteSidang' => 'guru.kenaikan.sidang']);
    }

    public function sidang(Rombel $rombel, Request $request, AmpuanGuru $ampuan, KenaikanSidang $sidang): View
    {
        abort_unless($ampuan->bolehRapor($request->user(), $rombel->id), 403);

        return view('kenaikan.sidang', [
            'rombel' => $rombel->load('tahunAjaran'),
            'sidang' => $sidang->untukRombel($rombel),
            'terkunci' => Finalisasi::terkunci($rombel),
            'targets' => collect(),
            'bisaEksekusi' => false,
        ]);
    }
}
