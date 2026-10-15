<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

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
        return view('admin.ppdb-pendaftar.show', [
            'pendaftar' => $pendaftar->load('periode.tahunAjaran'),
        ]);
    }

    public function verifikasi(Request $request, Pendaftar $pendaftar): RedirectResponse
    {
        if ($pendaftar->status !== Pendaftar::STATUS_MENUNGGU) {
            return back()->withErrors(['status' => 'Hanya pendaftar menunggu verifikasi yang bisa diverifikasi.']);
        }

        $data = $request->validate([
            'hasil' => ['required', 'in:terverifikasi,ditolak'],
            'catatan_verifikasi' => ['required_if:hasil,ditolak', 'nullable', 'string'],
        ]);

        $pendaftar->update([
            'status' => $data['hasil'],
            'catatan_verifikasi' => $data['catatan_verifikasi'] ?? null,
        ]);

        return back()->with('status', 'verifikasi-disimpan');
    }

    public function formDaftarUlang(Pendaftar $pendaftar): View
    {
        abort_unless($pendaftar->status === Pendaftar::STATUS_LOLOS, 403, 'Hanya yang lolos bisa daftar ulang.');

        $tahunId = $pendaftar->periode->tahun_ajaran_id;

        return view('admin.ppdb-pendaftar.daftar-ulang', [
            'pendaftar' => $pendaftar,
            'rombel' => Rombel::withCount('siswa')->where('tahun_ajaran_id', $tahunId)->where('tingkat', 1)->orderBy('nama')->get(),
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

        $rombel = Rombel::withCount('siswa')->findOrFail($data['rombel_id']);

        if ($rombel->tingkat !== 1 || $rombel->tahun_ajaran_id !== $pendaftar->periode->tahun_ajaran_id) {
            return back()->withErrors(['rombel_id' => 'Rombel harus kelas 1 di tahun ajaran periode ini.']);
        }

        if ($rombel->siswa_count >= $rombel->kapasitas) {
            return back()->withErrors(['rombel_id' => 'Rombel sudah penuh.']);
        }

        return DB::transaction(function () use ($pendaftar, $rombel) {
            $tahunMasuk = $pendaftar->periode->tahunMasuk();
            $urutan = Siswa::where('nis', 'like', $tahunMasuk.'%')->count() + 1;

            do {
                $nis = $tahunMasuk.str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);
                $urutan++;
            } while (Siswa::where('nis', $nis)->exists());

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
                'rombel_id' => $rombel->id,
                'ortu_user_id' => $ortu->id,
                'status' => 'aktif',
            ]);

            $pendaftar->update(['status' => Pendaftar::STATUS_DAFTAR_ULANG, 'siswa_id' => $siswa->id]);

            return redirect()->route('admin.ppdb-pendaftar.show', $pendaftar)->with([
                'status' => 'daftar-ulang-berhasil',
                'kredensial' => ['username' => $username, 'password' => $password],
            ]);
        });
    }
}
