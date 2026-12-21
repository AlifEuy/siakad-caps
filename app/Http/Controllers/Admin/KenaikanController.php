<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Kenaikan\EksekusiKenaikan;
use App\Actions\Kenaikan\NaikSemester;
use App\Http\Controllers\Controller;
use App\Http\Requests\EksekusiKenaikanRequest;
use App\Models\FinalisasiRapor as Finalisasi;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Queries\KenaikanSidang;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KenaikanController extends Controller
{
    public function index(): View
    {
        $aktif = TahunAjaran::aktif();

        $adaTahunBerikut = $aktif
            && TahunAjaran::ganjil()->where('nama', '>', $aktif->nama)->exists();

        return view('kenaikan.hub', [
            'aktif' => $aktif,
            'genap' => $aktif && $aktif->semester === TahunAjaran::SEMESTER_GANJIL
                ? TahunAjaran::where('nama', $aktif->nama)->where('semester', TahunAjaran::SEMESTER_GENAP)->first()
                : null,
            'finalBelum' => $aktif && $aktif->semester === TahunAjaran::SEMESTER_GANJIL
                ? $this->belumFinal($aktif)
                : 0,
            'adaTahunBerikut' => $adaTahunBerikut,
        ]);
    }

    public function kelas(KenaikanSidang $sidang): View
    {
        $rombels = Rombel::with('tahunAjaran')->orderByDesc('id')->get();

        $ringkasan = $rombels->mapWithKeys(fn (Rombel $rombel) => [
            $rombel->id => $sidang->untukRombel($rombel)['ringkasan'] + ['terkunci' => Finalisasi::terkunci($rombel)],
        ]);

        return view('kenaikan.index', ['rombels' => $rombels, 'ringkasan' => $ringkasan, 'ruteSidang' => 'admin.kenaikan.sidang']);
    }

    public function sidang(Rombel $rombel, KenaikanSidang $sidang): View|RedirectResponse
    {
        $aktif = TahunAjaran::aktif();
        $bisaNaikKelas = $aktif && $aktif->semester === TahunAjaran::SEMESTER_GENAP;

        $identitas = $rombel->tahunAjaran->identitas();
        $parts = explode('/', $identitas->nama);
        $nextNama = count($parts) === 2 ? ((int) $parts[0] + 1).'/'.((int) $parts[1] + 1) : null;
        $tujuanTahun = $nextNama
            ? TahunAjaran::ganjil()->where('nama', $nextNama)->first()
            : null;

        if (! $bisaNaikKelas || $tujuanTahun === null) {
            return redirect()->route('admin.kenaikan.index')
                ->withErrors(['kenaikan' => 'Naik kelas hanya dari semester Genap dan butuh tahun ajaran '.($nextNama ?? '').' Ganjil. Naik semester / buat tahun ajaran dulu.']);
        }

        $targetsNaik = $tujuanTahun
            ? Rombel::with('tahunAjaran')->where('tahun_ajaran_id', $tujuanTahun->id)->where('tingkat', $rombel->tingkat + 1)->orderByDesc('id')->get()
            : collect();
        $targetsTinggal = $tujuanTahun
            ? Rombel::with('tahunAjaran')->where('tahun_ajaran_id', $tujuanTahun->id)->where('tingkat', $rombel->tingkat)->orderByDesc('id')->get()
            : collect();

        $letter = mb_substr($rombel->nama, -1);
        $defaultNaikId = $targetsNaik->first(fn ($t) => mb_substr($t->nama, -1) === $letter)?->id ?? $targetsNaik->first()?->id;
        $defaultTinggalId = $targetsTinggal->first(fn ($t) => $t->nama === $rombel->nama)?->id ?? $targetsTinggal->first()?->id;

        return view('kenaikan.sidang', [
            'rombel' => $rombel->load('tahunAjaran'),
            'sidang' => $sidang->untukRombel($rombel),
            'terkunci' => Finalisasi::terkunci($rombel),
            'targets' => collect(),
            'targetsNaik' => $targetsNaik,
            'targetsTinggal' => $targetsTinggal,
            'defaultNaikId' => $defaultNaikId,
            'defaultTinggalId' => $defaultTinggalId,
            'tujuanTahun' => $tujuanTahun,
            'nextNama' => $nextNama,
            'bisaNaikKelas' => $bisaNaikKelas,
            'aktif' => $aktif,
            'bisaEksekusi' => true,
        ]);
    }

    public function eksekusi(Rombel $rombel, EksekusiKenaikanRequest $request, EksekusiKenaikan $aksi): RedirectResponse
    {
        $aksi->handle(
            $rombel,
            $request->input('tujuan', []),
            $request->input('keputusan', []),
            $request->input('catatan', []),
            $request->input('ikut', []),
            $request->user()
        );

        return redirect()->route('admin.kenaikan.sidang', $rombel)->with('status', 'kenaikan-dieksekusi');
    }

    public function naikSemester(NaikSemester $aksi): RedirectResponse
    {
        $hasil = $aksi->handle();

        if (! $hasil['ok']) {
            return back()->withErrors(['semester' => $hasil['pesan']]);
        }

        return redirect()->route('admin.kenaikan.index')->with('status', $hasil['pesan']);
    }

    private function belumFinal(TahunAjaran $ganjil): int
    {
        $rombelIds = Rombel::where('tahun_ajaran_id', $ganjil->id)->pluck('id');
        $final = Finalisasi::where('tahun_ajaran_id', $ganjil->id)->pluck('rombel_id')->all();

        return $rombelIds->diff($final)->count();
    }
}
