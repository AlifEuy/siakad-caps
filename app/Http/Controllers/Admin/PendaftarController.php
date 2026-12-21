<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Ppdb\PromosikanCadangan;
use App\Actions\Ppdb\VerifikasiBerkasPendaftar;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifikasiBerkasRequest;
use App\Models\Pendaftar;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PendaftarController extends Controller
{
    public function index(): View
    {
        return view('admin.ppdb-pendaftar.index', [
            'pendaftar' => Pendaftar::with('periode')->orderByDesc('id')->get(),
        ]);
    }

    public function show(Pendaftar $pendaftar): View
    {
        $pendaftar->load('periode.tahunAjaran');

        $sisaKuota = $pendaftar->status === Pendaftar::STATUS_CADANGAN
            ? $pendaftar->periode->sisaKuotaUntukJalur($pendaftar->jalur)
            : null;

        return view('admin.ppdb-pendaftar.show', [
            'pendaftar' => $pendaftar,
            'sisaKuota' => $sisaKuota,
        ]);
    }

    public function berkas(Pendaftar $pendaftar, string $jenis): StreamedResponse
    {
        abort_unless(array_key_exists($jenis, Pendaftar::BERKAS), 404);

        $path = $pendaftar->{Pendaftar::BERKAS[$jenis]};

        abort_unless($path && Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path);
    }

    public function simpanBerkas(
        VerifikasiBerkasRequest $request,
        Pendaftar $pendaftar,
        VerifikasiBerkasPendaftar $simpan,
    ): RedirectResponse {
        if (! in_array($pendaftar->status, [Pendaftar::STATUS_MENUNGGU, Pendaftar::STATUS_PERLU_PERBAIKAN], true)) {
            return back()->withErrors(['status' => 'Verifikasi berkas hanya bisa diubah saat pendaftar menunggu verifikasi.']);
        }

        $simpan->handle($pendaftar, $request->validated());

        return back()->with('status', 'berkas-verifikasi-disimpan');
    }

    public function verifikasi(Request $request, Pendaftar $pendaftar): RedirectResponse
    {
        if (! in_array($pendaftar->status, [Pendaftar::STATUS_MENUNGGU, Pendaftar::STATUS_PERLU_PERBAIKAN], true)) {
            return back()->withErrors(['status' => 'Hanya pendaftar yang masih diverifikasi yang bisa diputuskan.']);
        }

        $data = $request->validate([
            'hasil' => ['required', 'in:terverifikasi,perlu_perbaikan,ditolak'],
            'catatan_verifikasi' => ['required_if:hasil,ditolak', 'nullable', 'string'],
        ]);

        if ($data['hasil'] === Pendaftar::STATUS_TERVERIFIKASI) {
            if (! $pendaftar->berkasLengkap()) {
                return back()->withErrors(['hasil' => 'Ketiga berkas belum lengkap.']);
            }

            if (! $pendaftar->semuaBerkasSesuai()) {
                return back()->withErrors(['hasil' => 'Tandai ketiga berkas sebagai sesuai sebelum menerima pendaftar.']);
            }
        }

        if ($data['hasil'] === Pendaftar::STATUS_PERLU_PERBAIKAN && ! $pendaftar->adaBerkasTidakSesuai()) {
            return back()->withErrors(['hasil' => 'Tandai minimal satu berkas sebagai tidak sesuai sebelum meminta perbaikan.']);
        }

        $pendaftar->update([
            'status' => $data['hasil'],
            'catatan_verifikasi' => $data['catatan_verifikasi'] ?? null,
        ]);

        return back()->with('status', 'verifikasi-disimpan');
    }

    public function promosi(Pendaftar $pendaftar, PromosikanCadangan $promosi): RedirectResponse
    {
        if ($pendaftar->status !== Pendaftar::STATUS_CADANGAN) {
            return back()->withErrors(['status' => 'Hanya pendaftar cadangan yang bisa dipromosikan.']);
        }

        if ($galat = $promosi->handle($pendaftar)) {
            return back()->withErrors(['status' => $galat]);
        }

        return back()->with('status', 'promosi-berhasil');
    }

    public function formDaftarUlang(Pendaftar $pendaftar): View
    {
        abort_unless($pendaftar->status === Pendaftar::STATUS_LOLOS, 403, 'Hanya yang lolos bisa daftar ulang.');

        $tahunId = $pendaftar->periode->tahun_ajaran_id;

        return view('admin.ppdb-pendaftar.daftar-ulang', [
            'pendaftar' => $pendaftar,
            'rombel' => Rombel::withCount(['siswa' => fn ($query) => $query->aktif()])->where('tahun_ajaran_id', $tahunId)->where('tingkat', 1)->orderBy('nama')->get(),
            'kredensial' => session('kredensial'),
        ]);
    }

    public function daftarUlang(Request $request, Pendaftar $pendaftar): RedirectResponse
    {
        if ($pendaftar->status !== Pendaftar::STATUS_LOLOS) {
            return back()->withErrors(['status' => 'Hanya yang lolos bisa daftar ulang.']);
        }

        $data = $request->validate([
            'rombel_id' => ['required', 'exists:rombel,id'],
        ]);

        $rombel = Rombel::withCount(['siswa' => fn ($query) => $query->aktif()])->findOrFail($data['rombel_id']);

        if ($rombel->tingkat !== 1 || $rombel->tahun_ajaran_id !== $pendaftar->periode->tahun_ajaran_id) {
            return back()->withErrors(['rombel_id' => 'Rombel harus kelas 1 di tahun ajaran periode ini.']);
        }

        if ($rombel->siswa_count >= $rombel->kapasitas) {
            return back()->withErrors(['rombel_id' => 'Rombel sudah penuh.']);
        }

        return DB::transaction(function () use ($pendaftar, $rombel) {
            $tahunMasuk = $pendaftar->periode->tahunMasuk();
            $nis = Siswa::saranNis($tahunMasuk);

            $username = Str::slug($pendaftar->ortu_nama, '.');
            $dasar = $username;
            $i = 1;
            while (User::where('username', $username)->exists()) {
                $username = $dasar.'.'.(++$i);
            }

            $password = Str::random(10);

            $ortu = User::create([
                'name' => $pendaftar->ortu_nama,
                'username' => $username,
                'email' => $username.'@ortu.local',
                'password' => $password,
                'role' => Peran::ORANG_TUA,
            ]);

            $siswa = Siswa::create([
                'nis' => $nis,
                'nama' => $pendaftar->nama,
                'jk' => $pendaftar->jk,
                'tanggal_lahir' => $pendaftar->tanggal_lahir,
                'alamat' => $pendaftar->alamat,
                'foto' => $pendaftar->dok_foto,
                'rombel_id' => $rombel->id,
                'ortu_user_id' => $ortu->id,
                'status' => 'aktif',
            ]);

            $pendaftar->update(['status' => Pendaftar::STATUS_DAFTAR_ULANG, 'siswa_id' => $siswa->id]);

            $ortu->sinkronkanStatusOrtu();

            return redirect()->route('admin.ppdb-pendaftar.show', $pendaftar)->with([
                'status' => 'daftar-ulang-berhasil',
                'kredensial' => ['username' => $username, 'password' => $password],
            ]);
        });
    }
}
