<?php

use App\Http\Controllers\Admin\AbsensiController as AdminAbsensiController;
use App\Http\Controllers\Admin\CpController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\NilaiController as AdminNilaiController;
use App\Http\Controllers\Admin\PendaftarController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PpdbPeriodeController;
use App\Http\Controllers\Admin\RombelController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\TpController as AdminTpController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Guru\AbsensiController as GuruAbsensiController;
use App\Http\Controllers\Guru\JadwalController as GuruJadwalController;
use App\Http\Controllers\Guru\NilaiController as GuruNilaiController;
use App\Http\Controllers\Guru\TpController as GuruTpController;
use App\Http\Controllers\Ppdb\PendaftaranController;
use App\Http\Controllers\Ppdb\StatusController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'role:guru_kelas,guru_mapel'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/jadwal', [GuruJadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/absensi', [GuruAbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi', [GuruAbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/tp', [GuruTpController::class, 'index'])->name('tp.index');
    Route::get('/tp/tabel', [GuruTpController::class, 'table'])->name('tp.table');
    Route::get('/tp/create', [GuruTpController::class, 'create'])->name('tp.create');
    Route::post('/tp', [GuruTpController::class, 'store'])->name('tp.store');
    Route::get('/tp/{tp}/edit', [GuruTpController::class, 'edit'])->name('tp.edit');
    Route::put('/tp/{tp}', [GuruTpController::class, 'update'])->name('tp.update');
    Route::delete('/tp/{tp}', [GuruTpController::class, 'destroy'])->name('tp.destroy');
    Route::get('/nilai', [GuruNilaiController::class, 'index'])->name('nilai.index');
    Route::get('/nilai/tabel', [GuruNilaiController::class, 'table'])->name('nilai.table');
    Route::get('/nilai/tp-options', [GuruNilaiController::class, 'tpOptions'])->name('nilai.tp-options');
    Route::post('/nilai', [GuruNilaiController::class, 'store'])->name('nilai.store');
    Route::post('/nilai/isi-cepat', [GuruNilaiController::class, 'isiCepat'])->name('nilai.isi-cepat');
    Route::post('/nilai/deskripsi', [GuruNilaiController::class, 'deskripsi'])->name('nilai.deskripsi');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::prefix('ppdb')->name('ppdb.')->group(function () {
    Route::get('/', [PendaftaranController::class, 'beranda'])->name('beranda');
    Route::view('/alur', 'ppdb.alur')->name('alur');
    Route::view('/bantuan', 'ppdb.bantuan')->name('bantuan');
    Route::get('/daftar', [PendaftaranController::class, 'daftar'])->name('daftar');
    Route::post('/daftar/1', [PendaftaranController::class, 'simpanLangkah1'])->name('daftar.1');
    Route::post('/daftar/2', [PendaftaranController::class, 'simpanLangkah2'])->name('daftar.2');
    Route::post('/daftar/3', [PendaftaranController::class, 'simpanLangkah3'])->name('daftar.3');
    Route::post('/daftar/kirim', [PendaftaranController::class, 'kirim'])->name('daftar.kirim');
    Route::get('/sukses/{pendaftar}', [PendaftaranController::class, 'sukses'])->name('sukses');
    Route::get('/bukti/{pendaftar}', [PendaftaranController::class, 'bukti'])->name('bukti');
    Route::get('/status', [StatusController::class, 'form'])->name('status');
    Route::post('/status', [StatusController::class, 'periksa'])->name('status.periksa');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pengaturan', [PengaturanController::class, 'show'])->name('pengaturan.show');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::get('/pengguna/create', [PenggunaController::class, 'create'])->name('pengguna.create');
    Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
    Route::get('/pengguna/{pengguna}/edit', [PenggunaController::class, 'edit'])->name('pengguna.edit');
    Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])->name('pengguna.update');
    Route::put('/pengguna/{pengguna}/password', [PenggunaController::class, 'updatePassword'])->name('pengguna.password');
    Route::patch('/pengguna/{pengguna}/status', [PenggunaController::class, 'updateStatus'])->name('pengguna.status');

    Route::get('/tahun-ajaran', [TahunAjaranController::class, 'index'])->name('tahun-ajaran.index');
    Route::get('/tahun-ajaran/create', [TahunAjaranController::class, 'create'])->name('tahun-ajaran.create');
    Route::post('/tahun-ajaran', [TahunAjaranController::class, 'store'])->name('tahun-ajaran.store');
    Route::get('/tahun-ajaran/{tahun}', [TahunAjaranController::class, 'show'])->name('tahun-ajaran.show');
    Route::get('/tahun-ajaran/{tahun}/edit', [TahunAjaranController::class, 'edit'])->name('tahun-ajaran.edit');
    Route::put('/tahun-ajaran/{tahun}', [TahunAjaranController::class, 'update'])->name('tahun-ajaran.update');
    Route::delete('/tahun-ajaran/{tahun}', [TahunAjaranController::class, 'destroy'])->name('tahun-ajaran.destroy');
    Route::patch('/tahun-ajaran/{tahun}/aktif', [TahunAjaranController::class, 'aktifkan'])->name('tahun-ajaran.aktifkan');

    Route::get('/mapel', [MapelController::class, 'index'])->name('mapel.index');
    Route::get('/mapel/create', [MapelController::class, 'create'])->name('mapel.create');
    Route::post('/mapel', [MapelController::class, 'store'])->name('mapel.store');
    Route::get('/mapel/{mapel}/edit', [MapelController::class, 'edit'])->name('mapel.edit');
    Route::put('/mapel/{mapel}', [MapelController::class, 'update'])->name('mapel.update');
    Route::delete('/mapel/{mapel}', [MapelController::class, 'destroy'])->name('mapel.destroy');

    Route::get('/rombel', [RombelController::class, 'index'])->name('rombel.index');
    Route::get('/rombel/create', [RombelController::class, 'create'])->name('rombel.create');
    Route::post('/rombel', [RombelController::class, 'store'])->name('rombel.store');
    Route::get('/rombel/{rombel}/edit', [RombelController::class, 'edit'])->name('rombel.edit');
    Route::put('/rombel/{rombel}', [RombelController::class, 'update'])->name('rombel.update');
    Route::delete('/rombel/{rombel}', [RombelController::class, 'destroy'])->name('rombel.destroy');

    Route::get('/ppdb-periode', [PpdbPeriodeController::class, 'index'])->name('ppdb-periode.index');
    Route::get('/ppdb-periode/create', [PpdbPeriodeController::class, 'create'])->name('ppdb-periode.create');
    Route::post('/ppdb-periode', [PpdbPeriodeController::class, 'store'])->name('ppdb-periode.store');
    Route::get('/ppdb-periode/{periode}/edit', [PpdbPeriodeController::class, 'edit'])->name('ppdb-periode.edit');
    Route::put('/ppdb-periode/{periode}', [PpdbPeriodeController::class, 'update'])->name('ppdb-periode.update');
    Route::delete('/ppdb-periode/{periode}', [PpdbPeriodeController::class, 'destroy'])->name('ppdb-periode.destroy');
    Route::post('/ppdb-periode/{periode}/pengumuman', [PpdbPeriodeController::class, 'umumkan'])->name('ppdb-periode.umumkan');

    Route::get('/ppdb-pendaftar', [PendaftarController::class, 'index'])->name('ppdb-pendaftar.index');
    Route::get('/ppdb-pendaftar/{pendaftar}', [PendaftarController::class, 'show'])->name('ppdb-pendaftar.show');
    Route::patch('/ppdb-pendaftar/{pendaftar}/verifikasi', [PendaftarController::class, 'verifikasi'])->name('ppdb-pendaftar.verifikasi');
    Route::get('/ppdb-pendaftar/{pendaftar}/daftar-ulang', [PendaftarController::class, 'formDaftarUlang'])->name('ppdb-pendaftar.daftar-ulang.form');
    Route::post('/ppdb-pendaftar/{pendaftar}/daftar-ulang', [PendaftarController::class, 'daftarUlang'])->name('ppdb-pendaftar.daftar-ulang');

    Route::get('/absensi', [AdminAbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi/{rombel}/{tanggal}', [AdminAbsensiController::class, 'show'])->name('absensi.show')->where('tanggal', '[0-9]{4}-[0-9]{2}-[0-9]{2}');
    Route::post('/absensi/buka', [AdminAbsensiController::class, 'buka'])->name('absensi.buka');
    Route::post('/absensi/kunci', [AdminAbsensiController::class, 'kunci'])->name('absensi.kunci');

    Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
    Route::get('/guru/create', [GuruController::class, 'create'])->name('guru.create');
    Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
    Route::get('/guru/{guru}/edit', [GuruController::class, 'edit'])->name('guru.edit');
    Route::put('/guru/{guru}', [GuruController::class, 'update'])->name('guru.update');
    Route::delete('/guru/{guru}', [GuruController::class, 'destroy'])->name('guru.destroy');

    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('/siswa/{siswa}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
    Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

    Route::get('/jadwal', [AdminJadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/create', [AdminJadwalController::class, 'create'])->name('jadwal.create');
    Route::post('/jadwal', [AdminJadwalController::class, 'store'])->name('jadwal.store');
    Route::get('/jadwal/{jadwal}/edit', [AdminJadwalController::class, 'edit'])->name('jadwal.edit');
    Route::put('/jadwal/{jadwal}', [AdminJadwalController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{jadwal}', [AdminJadwalController::class, 'destroy'])->name('jadwal.destroy');

    Route::get('/tp', [AdminTpController::class, 'index'])->name('tp.index');
    Route::get('/tp/tabel', [AdminTpController::class, 'table'])->name('tp.table');
    Route::get('/tp/create', [AdminTpController::class, 'create'])->name('tp.create');
    Route::post('/tp', [AdminTpController::class, 'store'])->name('tp.store');
    Route::get('/tp/{tp}/edit', [AdminTpController::class, 'edit'])->name('tp.edit');
    Route::put('/tp/{tp}', [AdminTpController::class, 'update'])->name('tp.update');
    Route::delete('/tp/{tp}', [AdminTpController::class, 'destroy'])->name('tp.destroy');

    Route::get('/cp', [CpController::class, 'index'])->name('cp.index');
    Route::get('/cp/create', [CpController::class, 'create'])->name('cp.create');
    Route::post('/cp', [CpController::class, 'store'])->name('cp.store');
    Route::get('/cp/{cp}/edit', [CpController::class, 'edit'])->name('cp.edit');
    Route::put('/cp/{cp}', [CpController::class, 'update'])->name('cp.update');
    Route::delete('/cp/{cp}', [CpController::class, 'destroy'])->name('cp.destroy');

    Route::get('/nilai', [AdminNilaiController::class, 'index'])->name('nilai.index');
    Route::get('/nilai/tabel', [AdminNilaiController::class, 'table'])->name('nilai.table');
    Route::get('/nilai/tp-options', [AdminNilaiController::class, 'tpOptions'])->name('nilai.tp-options');
    Route::post('/nilai', [AdminNilaiController::class, 'store'])->name('nilai.store');
    Route::post('/nilai/isi-cepat', [AdminNilaiController::class, 'isiCepat'])->name('nilai.isi-cepat');
    Route::post('/nilai/deskripsi', [AdminNilaiController::class, 'deskripsi'])->name('nilai.deskripsi');
});

require __DIR__.'/auth.php';
