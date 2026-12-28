<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Rombel\SimpanRombel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RombelRequest;
use App\Http\Requests\FilterRombelRequest;
use App\Models\FinalisasiRapor;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RombelController extends Controller
{
    public function index(FilterRombelRequest $request): View
    {
        $tahunId = $this->tahunId($request);

        return view('admin.rombel.index', [
            'rombel' => $this->daftarRombel($tahunId),
            'tahuns' => TahunAjaran::ganjil()->orderByDesc('nama')->get(),
            'tahunId' => $tahunId,
        ]);
    }

    public function table(FilterRombelRequest $request): View
    {
        return view('admin.rombel._table', [
            'rombel' => $this->daftarRombel($this->tahunId($request)),
        ]);
    }

    public function show(Rombel $rombel): View
    {
        $rombel->loadMissing(['tahunAjaran', 'wali']);

        return view('admin.rombel.show', [
            'rombel' => $rombel,
            'siswa' => $rombel->siswa()->orderBy('nama')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.rombel.create', [
            'tahun' => TahunAjaran::ganjil()->orderByDesc('nama')->get(),
            'tahunAktif' => TahunAjaran::aktif()?->identitas(),
            'wali' => User::where('role', Peran::GURU_KELAS)->where('is_active', true)->orderBy('name')->get(),
            ...$this->petaForm(),
        ]);
    }

    public function store(RombelRequest $request, SimpanRombel $simpan): RedirectResponse
    {
        $simpan->handle($request->validated());

        return redirect()->route('admin.rombel.index')->with('status', 'rombel-dibuat');
    }

    public function edit(Rombel $rombel): View
    {
        $wali = User::where('role', Peran::GURU_KELAS)
            ->where(fn ($query) => $query->where('is_active', true)->orWhereKey($rombel->wali_user_id))
            ->orderBy('name')
            ->get();

        return view('admin.rombel.edit', [
            'rombel' => $rombel,
            'tahun' => TahunAjaran::ganjil()->orderByDesc('nama')->get(),
            'wali' => $wali,
            ...$this->petaForm(),
        ]);
    }

    public function update(RombelRequest $request, Rombel $rombel, SimpanRombel $simpan): RedirectResponse
    {
        $simpan->handle($request->validated(), $rombel);

        return redirect()->route('admin.rombel.index')->with('status', 'rombel-diubah');
    }

    public function destroy(Rombel $rombel): RedirectResponse
    {
        if ($rombel->siswa()->aktif()->exists()) {
            return back()->withErrors(['rombel' => 'Rombel berisi siswa aktif sehingga tidak bisa dihapus.']);
        }

        if (FinalisasiRapor::where('rombel_id', $rombel->id)->exists()) {
            return back()->withErrors(['rombel' => 'Rombel memiliki rapor final sehingga tidak bisa dihapus.']);
        }

        $rombel->delete();

        return redirect()->route('admin.rombel.index')->with('status', 'rombel-dihapus');
    }

    /** Tahun terpilih (dinormalkan ke baris Ganjil), default ke tahun ajaran aktif. */
    private function tahunId(FilterRombelRequest $request): ?int
    {
        $diminta = $request->input('tahun_ajaran_id');
        $tahun = $diminta ? TahunAjaran::find($diminta) : TahunAjaran::aktif();

        return $tahun?->identitas()->id;
    }

    private function daftarRombel(?int $tahunId)
    {
        return Rombel::with(['tahunAjaran', 'wali'])
            ->withCount(['siswa' => fn ($query) => $query->aktif()])
            ->when($tahunId, fn ($query) => $query->where('tahun_ajaran_id', $tahunId))
            ->orderByDesc('id')
            ->get();
    }

    /** Peta nama per tingkat dan wali terisi per tahun untuk bantuan form. */
    private function petaForm(): array
    {
        $semua = Rombel::get(['tahun_ajaran_id', 'tingkat', 'nama', 'wali_user_id']);

        return [
            'petaNama' => $semua->groupBy('tahun_ajaran_id')->map(
                fn ($rows) => $rows->groupBy('tingkat')->map(fn ($r) => $r->pluck('nama')->values())
            ),
            'waliTerisi' => $semua->groupBy('tahun_ajaran_id')->map(
                fn ($rows) => $rows->pluck('wali_user_id')->values()
            ),
        ];
    }
}
