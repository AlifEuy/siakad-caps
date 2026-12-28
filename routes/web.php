<?php

use App\Http\Controllers\Admin\AbsensiController as AdminAbsensiController;
use App\Http\Controllers\Admin\CpController;
use App\Http\Controllers\Admin\EkskulController as AdminEkskulController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\HariLiburController as AdminHariLiburController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\KenaikanController as AdminKenaikanController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\NilaiController as AdminNilaiController;
use App\Http\Controllers\Admin\PantauController as AdminPantauController;
use App\Http\Controllers\Admin\PendaftarController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PengumumanController as AdminPengumumanController;
use App\Http\Controllers\Admin\PpdbPeriodeController;
use App\Http\Controllers\Admin\ProjekP5Controller as AdminProjekP5Controller;
use App\Http\Controllers\Admin\RaporController as AdminRaporController;
use App\Http\Controllers\Admin\RombelController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\TpController as AdminTpController;
use App\Http\Controllers\ArsipRaporController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EksporAbsensiController;
use App\Http\Controllers\Guru\AbsensiController as GuruAbsensiController;
use App\Http\Controllers\Guru\EkskulController as GuruEkskulController;
use App\Http\Controllers\Guru\JadwalController as GuruJadwalController;
use App\Http\Controllers\Guru\KenaikanController as GuruKenaikanController;
use App\Http\Controllers\Guru\NilaiController as GuruNilaiController;
use App\Http\Controllers\Guru\P5Controller as GuruP5Controller;
use App\Http\Controllers\Guru\PengumumanController as GuruPengumumanController;
use App\Http\Controllers\Guru\RaporController as GuruRaporController;
use App\Http\Controllers\Guru\TpController as GuruTpController;
use App\Http\Controllers\OrangTua\PengumumanController as OrtuPengumumanController;
use App\Http\Controllers\OrangTua\PortalController as OrtuPortalController;
use App\Http\Controllers\OrangTua\RaporController as OrtuRaporController;
use App\Http\Controllers\Ppdb\PendaftaranController;
use App\Http\Controllers\Ppdb\PerbaikanController;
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
    Route::get('/absensi/ekspor', EksporAbsensiController::class)->name('absensi.ekspor');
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

    Route::get('/p5', [GuruP5Controller::class, 'index'])->name('p5.index');
    Route::get('/p5/tabel', [GuruP5Controller::class, 'table'])->name('p5.table');
    Route::post('/p5', [GuruP5Controller::class, 'store'])->name('p5.store');

    Route::get('/ekskul', [GuruEkskulController::class, 'index'])->name('ekskul.index');
    Route::get('/ekskul/tabel', [GuruEkskulController::class, 'table'])->name('ekskul.table');
    Route::post('/ekskul', [GuruEkskulController::class, 'store'])->name('ekskul.store');

    Route::get('/pengumuman', [GuruPengumumanController::class, 'index'])->name('pengumuman.index');
    Route::get('/pengumuman/{pengumuman}', [GuruPengumumanController::class, 'show'])->name('pengumuman.show');
});

Route::middleware(['auth', 'role:guru_kelas'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/rapor', [GuruRaporController::class, 'index'])->name('rapor.index');
    Route::get('/rapor/{rombel}', [GuruRaporController::class, 'rombel'])->name('rapor.rombel');
    Route::post('/rapor/catatan', [GuruRaporController::class, 'simpanCatatan'])->name('rapor.catatan.store');
    Route::get('/rapor/{rombel}/siswa/{siswa}', [GuruRaporController::class, 'show'])->name('rapor.show');
    Route::get('/rapor/{rombel}/siswa/{siswa}/p5', [GuruRaporController::class, 'showP5'])->name('rapor.show-p5');
    Route::post('/rapor/{rombel}/finalisasi', [GuruRaporController::class, 'finalisasi'])->name('rapor.finalisasi');
    Route::get('/rapor/{rombel}/siswa/{siswa}/unduh', [GuruRaporController::class, 'unduh'])->name('rapor.unduh');
    Route::get('/rapor/{rombel}/siswa/{siswa}/unduh-p5', [GuruRaporController::class, 'unduhP5'])->name('rapor.unduh-p5');
    Route::get('/rapor/{rombel}/unduh', [GuruRaporController::class, 'unduhRombel'])->name('rapor.unduh-rombel');
    Route::get('/rapor/{rombel}/siswa/{siswa}/pratinjau', [GuruRaporController::class, 'pratinjau'])->name('rapor.pratinjau');
    Route::get('/rapor/{rombel}/siswa/{siswa}/pratinjau-p5', [GuruRaporController::class, 'pratinjauP5'])->name('rapor.pratinjau-p5');
    Route::get('/rapor/{rombel}/pratinjau', [GuruRaporController::class, 'pratinjauRombel'])->name('rapor.pratinjau-rombel');
});

Route::middleware(['auth', 'role:guru_kelas'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/kenaikan', [GuruKenaikanController::class, 'index'])->name('kenaikan.index');
    Route::get('/kenaikan/{rombel}', [GuruKenaikanController::class, 'sidang'])->name('kenaikan.sidang');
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
    Route::get('/perbaikan', [PerbaikanController::class, 'form'])->name('perbaikan');
    Route::post('/perbaikan', [PerbaikanController::class, 'periksa'])->middleware('throttle:6,1')->name('perbaikan.periksa');
    Route::get('/perbaikan/berkas', [PerbaikanController::class, 'berkas'])->name('perbaikan.berkas');
    Route::post('/perbaikan/berkas', [PerbaikanController::class, 'simpan'])->name('perbaikan.simpan');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pengaturan', [PengaturanController::class, 'show'])->name('pengaturan.show');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::get('/pengguna/table', [PenggunaController::class, 'table'])->name('pengguna.table');
    Route::get('/pengguna/create', [PenggunaController::class, 'create'])->name('pengguna.create');
    Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
    Route::get('/pengguna/{pengguna}/edit', [PenggunaController::class, 'edit'])->name('pengguna.edit');
    Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])->name('pengguna.update');
    Route::get('/pengguna/{pengguna}/password', [PenggunaController::class, 'passwordForm'])->name('pengguna.password.form');
    Route::put('/pengguna/{pengguna}/password', [PenggunaController::class, 'updatePassword'])->name('pengguna.password');

    Route::get('/tahun-ajaran', [TahunAjaranController::class, 'index'])->name('tahun-ajaran.index');
    Route::get('/tahun-ajaran/create', [TahunAjaranController::class, 'create'])->name('tahun-ajaran.create');
    Route::post('/tahun-ajaran', [TahunAjaranController::class, 'store'])->name('tahun-ajaran.store');
    Route::get('/tahun-ajaran/salin', [TahunAjaranController::class, 'salin'])->name('tahun-ajaran.salin');
    Route::post('/tahun-ajaran/salin', [TahunAjaranController::class, 'tempel'])->name('tahun-ajaran.tempel');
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

    Route::get('/hari-libur', [AdminHariLiburController::class, 'index'])->name('hari-libur.index');
    Route::get('/hari-libur/create', [AdminHariLiburController::class, 'create'])->name('hari-libur.create');
    Route::post('/hari-libur', [AdminHariLiburController::class, 'store'])->name('hari-libur.store');
    Route::get('/hari-libur/{hari_libur}/edit', [AdminHariLiburController::class, 'edit'])->name('hari-libur.edit');
    Route::put('/hari-libur/{hari_libur}', [AdminHariLiburController::class, 'update'])->name('hari-libur.update');
    Route::delete('/hari-libur/{hari_libur}', [AdminHariLiburController::class, 'destroy'])->name('hari-libur.destroy');

    Route::get('/rombel', [RombelController::class, 'index'])->name('rombel.index');
    Route::get('/rombel/tabel', [RombelController::class, 'table'])->name('rombel.table');
    Route::get('/rombel/create', [RombelController::class, 'create'])->name('rombel.create');
    Route::post('/rombel', [RombelController::class, 'store'])->name('rombel.store');
    Route::get('/rombel/{rombel}', [RombelController::class, 'show'])->name('rombel.show');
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
    Route::post('/ppdb-periode/{periode}/tutup', [PpdbPeriodeController::class, 'tutup'])->name('ppdb-periode.tutup');
    Route::post('/ppdb-periode/{periode}/buka', [PpdbPeriodeController::class, 'buka'])->name('ppdb-periode.buka');

    Route::get('/ppdb-pendaftar', [PendaftarController::class, 'index'])->name('ppdb-pendaftar.index');
    Route::get('/ppdb-pendaftar/{pendaftar}', [PendaftarController::class, 'show'])->name('ppdb-pendaftar.show');
    Route::get('/ppdb-pendaftar/{pendaftar}/berkas/{jenis}', [PendaftarController::class, 'berkas'])
        ->whereIn('jenis', ['kk', 'akta', 'foto'])
        ->name('ppdb-pendaftar.berkas.lihat');
    Route::patch('/ppdb-pendaftar/{pendaftar}/berkas', [PendaftarController::class, 'simpanBerkas'])->name('ppdb-pendaftar.berkas.simpan');
    Route::patch('/ppdb-pendaftar/{pendaftar}/verifikasi', [PendaftarController::class, 'verifikasi'])->name('ppdb-pendaftar.verifikasi');
    Route::post('/ppdb-pendaftar/{pendaftar}/promosi', [PendaftarController::class, 'promosi'])->name('ppdb-pendaftar.promosi');
    Route::get('/ppdb-pendaftar/{pendaftar}/daftar-ulang', [PendaftarController::class, 'formDaftarUlang'])->name('ppdb-pendaftar.daftar-ulang.form');
    Route::post('/ppdb-pendaftar/{pendaftar}/daftar-ulang', [PendaftarController::class, 'daftarUlang'])->name('ppdb-pendaftar.daftar-ulang');

    Route::get('/absensi', [AdminAbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi/ekspor', EksporAbsensiController::class)->name('absensi.ekspor');
    Route::get('/absensi/{rombel}/{tanggal}', [AdminAbsensiController::class, 'show'])->name('absensi.show')->where('tanggal', '[0-9]{4}-[0-9]{2}-[0-9]{2}');
    Route::post('/absensi/buka', [AdminAbsensiController::class, 'buka'])->name('absensi.buka');
    Route::post('/absensi/kunci', [AdminAbsensiController::class, 'kunci'])->name('absensi.kunci');

    Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
    Route::get('/guru/tabel', [GuruController::class, 'table'])->name('guru.table');
    Route::patch('/guru/{guru}/status', [GuruController::class, 'updateStatus'])->name('guru.status');
    Route::get('/guru/{guru}/ganti-wali', [GuruController::class, 'gantiWali'])->name('guru.ganti-wali');
    Route::post('/guru/{guru}/ganti-wali', [GuruController::class, 'simpanWali'])->name('guru.simpan-wali');
    Route::get('/guru/create', [GuruController::class, 'create'])->name('guru.create');
    Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
    Route::get('/guru/{guru}/edit', [GuruController::class, 'edit'])->name('guru.edit');
    Route::put('/guru/{guru}', [GuruController::class, 'update'])->name('guru.update');
    Route::delete('/guru/{guru}', [GuruController::class, 'destroy'])->name('guru.destroy');

    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/tabel', [SiswaController::class, 'table'])->name('siswa.table');
    Route::get('/siswa/impor', [SiswaController::class, 'impor'])->name('siswa.impor');
    Route::get('/siswa/contoh', [SiswaController::class, 'contoh'])->name('siswa.contoh');
    Route::post('/siswa/impor', [SiswaController::class, 'proses'])->name('siswa.proses');
    Route::get('/siswa/kredensial', [SiswaController::class, 'kredensial'])->name('siswa.kredensial');
    Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('/siswa/{siswa}', [SiswaController::class, 'show'])->name('siswa.show');
    Route::get('/siswa/{siswa}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
    Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::patch('/siswa/{siswa}/status', [SiswaController::class, 'updateStatus'])->name('siswa.status');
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

    Route::get('/p5', [AdminProjekP5Controller::class, 'index'])->name('p5.index');
    Route::get('/p5/create', [AdminProjekP5Controller::class, 'create'])->name('p5.create');
    Route::post('/p5', [AdminProjekP5Controller::class, 'store'])->name('p5.store');
    Route::get('/p5/{projek}/edit', [AdminProjekP5Controller::class, 'edit'])->name('p5.edit');
    Route::put('/p5/{projek}', [AdminProjekP5Controller::class, 'update'])->name('p5.update');
    Route::delete('/p5/{projek}', [AdminProjekP5Controller::class, 'destroy'])->name('p5.destroy');
    Route::get('/p5-nilai', [AdminPantauController::class, 'p5'])->name('p5-nilai.index');
    Route::get('/p5-nilai/tabel', [AdminPantauController::class, 'p5Tabel'])->name('p5-nilai.table');

    Route::get('/ekskul', [AdminEkskulController::class, 'index'])->name('ekskul.index');
    Route::get('/ekskul/create', [AdminEkskulController::class, 'create'])->name('ekskul.create');
    Route::post('/ekskul', [AdminEkskulController::class, 'store'])->name('ekskul.store');
    Route::get('/ekskul/{ekskul}/edit', [AdminEkskulController::class, 'edit'])->name('ekskul.edit');
    Route::put('/ekskul/{ekskul}', [AdminEkskulController::class, 'update'])->name('ekskul.update');
    Route::delete('/ekskul/{ekskul}', [AdminEkskulController::class, 'destroy'])->name('ekskul.destroy');
    Route::get('/ekskul-nilai', [AdminPantauController::class, 'ekskul'])->name('ekskul-nilai.index');
    Route::get('/ekskul-nilai/tabel', [AdminPantauController::class, 'ekskulTabel'])->name('ekskul-nilai.table');

    Route::get('/rapor', [AdminRaporController::class, 'index'])->name('rapor.index');
    Route::get('/rapor/{rombel}', [AdminRaporController::class, 'rombel'])->name('rapor.rombel');
    Route::get('/rapor/{rombel}/siswa/{siswa}', [AdminRaporController::class, 'show'])->name('rapor.show');
    Route::get('/rapor/{rombel}/siswa/{siswa}/p5', [AdminRaporController::class, 'showP5'])->name('rapor.show-p5');
    Route::post('/rapor/{rombel}/buka', [AdminRaporController::class, 'buka'])->name('rapor.buka');
    Route::get('/rapor/{rombel}/siswa/{siswa}/unduh', [AdminRaporController::class, 'unduh'])->name('rapor.unduh');
    Route::get('/rapor/{rombel}/siswa/{siswa}/unduh-p5', [AdminRaporController::class, 'unduhP5'])->name('rapor.unduh-p5');
    Route::get('/rapor/{rombel}/unduh', [AdminRaporController::class, 'unduhRombel'])->name('rapor.unduh-rombel');
    Route::get('/rapor/{rombel}/siswa/{siswa}/pratinjau', [AdminRaporController::class, 'pratinjau'])->name('rapor.pratinjau');
    Route::get('/rapor/{rombel}/siswa/{siswa}/pratinjau-p5', [AdminRaporController::class, 'pratinjauP5'])->name('rapor.pratinjau-p5');
    Route::get('/rapor/{rombel}/pratinjau', [AdminRaporController::class, 'pratinjauRombel'])->name('rapor.pratinjau-rombel');

    Route::get('/kenaikan', [AdminKenaikanController::class, 'index'])->name('kenaikan.index');
    Route::get('/kenaikan/kelas', [AdminKenaikanController::class, 'kelas'])->name('kenaikan.kelas');
    Route::get('/kenaikan/{rombel}', [AdminKenaikanController::class, 'sidang'])->name('kenaikan.sidang');
    Route::post('/kenaikan/{rombel}/eksekusi', [AdminKenaikanController::class, 'eksekusi'])->name('kenaikan.eksekusi');
    Route::post('/kenaikan/naik-semester', [AdminKenaikanController::class, 'naikSemester'])->name('kenaikan.naik-semester');

    Route::get('/pengumuman', [AdminPengumumanController::class, 'index'])->name('pengumuman.index');
    Route::get('/pengumuman/create', [AdminPengumumanController::class, 'create'])->name('pengumuman.create');
    Route::post('/pengumuman', [AdminPengumumanController::class, 'store'])->name('pengumuman.store');
    Route::get('/pengumuman/{pengumuman}', [AdminPengumumanController::class, 'show'])->name('pengumuman.show');
    Route::get('/pengumuman/{pengumuman}/edit', [AdminPengumumanController::class, 'edit'])->name('pengumuman.edit');
    Route::put('/pengumuman/{pengumuman}', [AdminPengumumanController::class, 'update'])->name('pengumuman.update');
    Route::delete('/pengumuman/{pengumuman}', [AdminPengumumanController::class, 'destroy'])->name('pengumuman.destroy');
});

Route::middleware(['auth', 'role:orang_tua'])->prefix('orang-tua')->name('orang-tua.')->group(function () {
    Route::get('/', [OrtuPortalController::class, 'beranda'])->name('beranda');
    Route::get('/nilai', [OrtuPortalController::class, 'nilai'])->name('nilai.index');
    Route::get('/kehadiran', [OrtuPortalController::class, 'kehadiran'])->name('kehadiran.index');
    Route::get('/buku-rapor', [OrtuPortalController::class, 'bukuRapor'])->name('buku-rapor.index');
    Route::get('/rapor', [OrtuRaporController::class, 'index'])->name('rapor.index');
    Route::get('/rapor/{siswa}', [OrtuRaporController::class, 'show'])->name('rapor.show');
    Route::get('/rapor/{siswa}/p5', [OrtuRaporController::class, 'showP5'])->name('rapor.show-p5');
    Route::get('/rapor/{siswa}/unduh', [OrtuRaporController::class, 'unduh'])->name('rapor.unduh');
    Route::get('/rapor/{siswa}/unduh-p5', [OrtuRaporController::class, 'unduhP5'])->name('rapor.unduh-p5');
    Route::get('/rapor/{siswa}/pratinjau', [OrtuRaporController::class, 'pratinjau'])->name('rapor.pratinjau');
    Route::get('/rapor/{siswa}/pratinjau-p5', [OrtuRaporController::class, 'pratinjauP5'])->name('rapor.pratinjau-p5');
    Route::get('/pengumuman', [OrtuPengumumanController::class, 'index'])->name('pengumuman.index');
    Route::get('/pengumuman/{pengumuman}', [OrtuPengumumanController::class, 'show'])->name('pengumuman.show');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->prefix('arsip-rapor')->name('arsip.rapor.')->group(function () {
    Route::get('/{arsip}', [ArsipRaporController::class, 'show'])->name('show');
    Route::get('/{arsip}/p5', [ArsipRaporController::class, 'show'])->defaults('dokumen', 'p5')->name('show-p5');
    Route::get('/{arsip}/unduh', [ArsipRaporController::class, 'unduh'])->name('unduh');
    Route::get('/{arsip}/unduh-p5', [ArsipRaporController::class, 'unduh'])->defaults('dokumen', 'p5')->name('unduh-p5');
    Route::get('/{arsip}/pratinjau', [ArsipRaporController::class, 'pratinjau'])->name('pratinjau');
    Route::get('/{arsip}/pratinjau-p5', [ArsipRaporController::class, 'pratinjau'])->defaults('dokumen', 'p5')->name('pratinjau-p5');
});
