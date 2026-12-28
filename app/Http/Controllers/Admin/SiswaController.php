<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Siswa\HapusSiswa;
use App\Actions\Siswa\ImportSiswa;
use App\Actions\Siswa\SimpanSiswa;
use App\Exports\SiswaTemplate;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImporSiswaRequest;
use App\Http\Requests\Admin\SiswaRequest;
use App\Http\Requests\FilterSiswaRequest;
use App\Models\ImportLog;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Queries\SiswaGrid;
use App\Support\Peran;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index(FilterSiswaRequest $request, SiswaGrid $grid): View
    {
        return view('admin.siswa.index', $grid->data($request->input('status'), $this->tahunId($request)) + [
            'tahuns' => TahunAjaran::ganjil()->orderByDesc('nama')->get(),
            'filter' => $request->only(['status', 'tahun_ajaran_id']),
        ]);
    }

    public function table(FilterSiswaRequest $request, SiswaGrid $grid): View
    {
        return view('admin.siswa._table', $grid->data($request->input('status'), $this->tahunId($request)));
    }

    public function create(): View
    {
        return view('admin.siswa.create', [
            'rombel' => $this->rombelOptions(),
            'ortu' => $this->ortuOptions(),
        ]);
    }

    public function show(Siswa $siswa): View
    {
        $siswa->load(['rombel.tahunAjaran', 'orangTua']);

        return view('admin.siswa.show', ['siswa' => $siswa]);
    }

    public function store(SiswaRequest $request, SimpanSiswa $simpan): RedirectResponse
    {
        $data = $request->validated();
        unset($data['foto'], $data['hapus_foto']);

        $simpan->handle($data, null, $request->file('foto'));

        return redirect()->route('admin.siswa.index')->with('status', 'siswa-dibuat');
    }

    public function edit(Siswa $siswa): View
    {
        $rombelIds = Rombel::where('tahun_ajaran_id', TahunAjaran::aktif()?->identitas()->id)->pluck('id')->all();

        if ($siswa->rombel_id && ! in_array($siswa->rombel_id, $rombelIds, true)) {
            $rombelIds[] = $siswa->rombel_id;
        }

        return view('admin.siswa.edit', [
            'siswa' => $siswa,
            'rombel' => Rombel::with('tahunAjaran')->whereIn('id', $rombelIds)->orderByDesc('id')->get(),
            'ortu' => $this->ortuOptions(),
        ]);
    }

    public function update(SiswaRequest $request, Siswa $siswa, SimpanSiswa $simpan): RedirectResponse
    {
        $data = $request->validated();
        $hapusFoto = (bool) ($data['hapus_foto'] ?? false);
        unset($data['foto'], $data['hapus_foto']);

        $simpan->handle($data, $siswa, $request->file('foto'), $hapusFoto);

        return redirect()->route('admin.siswa.index')->with('status', 'siswa-diubah');
    }

    public function updateStatus(Request $request, Siswa $siswa): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in([Siswa::AKTIF, Siswa::NONAKTIF])]]);
        $siswa->update(['status' => $data['status']]);

        $siswa->refresh()->orangTua?->sinkronkanStatusOrtu();

        return back()->with('status', $data['status'] === Siswa::AKTIF ? 'siswa-diaktifkan' : 'siswa-dinonaktifkan');
    }

    public function destroy(Siswa $siswa, HapusSiswa $hapus): RedirectResponse
    {
        $hapus->handle($siswa);

        return redirect()->route('admin.siswa.index')->with('status', 'siswa-dihapus');
    }

    public function impor(Request $request): View
    {
        $request->session()->keep(['hasil_impor']);

        return view('admin.siswa.impor', [
            'hasil' => session('hasil_impor'),
            'riwayat' => ImportLog::with('user')->orderByDesc('id')->limit(5)->get(),
        ]);
    }

    public function contoh()
    {
        return Excel::download(new SiswaTemplate, 'template-siswa.xlsx');
    }

    public function proses(ImporSiswaRequest $request, ImportSiswa $impor): RedirectResponse
    {
        $aktif = TahunAjaran::aktif();

        abort_unless($aktif, 422, 'Belum ada tahun ajaran aktif.');

        $hasil = $impor->handle($request->file('berkas')->getRealPath(), $aktif->identitas()->id);

        ImportLog::create([
            'user_id' => $request->user()->id,
            'dibuat' => $hasil['dibuat'],
            'gagal' => count($hasil['gagal']),
        ]);

        return back()->with('status', 'siswa-diimpor')->with('hasil_impor', $hasil);
    }

    public function kredensial(Request $request)
    {
        $request->session()->keep(['hasil_impor']);
        $kredensial = $request->session()->get('hasil_impor.kredensial', []);

        abort_unless($kredensial !== [], 404);

        $nama = 'kredensial-ortu-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($kredensial) {
            $keluar = fopen('php://output', 'w');
            fputcsv($keluar, ['nama', 'username', 'sandi']);

            foreach ($kredensial as $akun) {
                fputcsv($keluar, [$akun['nama'], $akun['username'], $akun['sandi']]);
            }

            fclose($keluar);
        }, $nama, ['Content-Type' => 'text/csv']);
    }

    private function tahunId(FilterSiswaRequest $request): ?int
    {
        $diminta = $request->input('tahun_ajaran_id');

        return $diminta ? TahunAjaran::find($diminta)?->identitas()->id : null;
    }

    private function rombelOptions(): Collection
    {
        $aktif = TahunAjaran::aktif();

        return Rombel::with('tahunAjaran')
            ->when($aktif, fn ($query) => $query->where('tahun_ajaran_id', $aktif->identitas()->id))
            ->orderByDesc('id')
            ->get();
    }

    private function ortuOptions(): Collection
    {
        return User::with('anak')->where('role', Peran::ORANG_TUA)->orderBy('name')->get();
    }
}
