<?php

use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Support\Carbon;

beforeEach(function () {
    Carbon::setTestNow(Carbon::parse('2026-10-14 08:00:00'));
    $tahun = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'ganjil',
        'tanggal_mulai' => '2026-07-01',
        'tanggal_selesai' => '2026-12-31',
        'aktif' => true,
    ]);
    $this->waliA = User::factory()->create(['role' => 'guru_kelas']);
    $this->waliB = User::factory()->create(['role' => 'guru_kelas']);
    $this->rombelA = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => $this->waliA->id,
    ]);
    Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4B',
        'wali_user_id' => $this->waliB->id,
    ]);
    Siswa::create([
        'nis' => '001',
        'nisn' => '1234567890',
        'nama' => 'Anak A',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
        'rombel_id' => $this->rombelA->id,
    ]);
    $this->mtk = Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
});

afterEach(function () {
    Carbon::setTestNow();
});

test('admin melihat ringkasan sekolah', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get('/dashboard')
        ->assertOk()
        ->assertSee('Siswa Aktif')
        ->assertSee('MBG Hari Ini');
});

test('dashboard admin memuat widget grafik MBG dan perhatian', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get('/dashboard')
        ->assertOk()
        ->assertSee('MBG Hari Ini')
        ->assertSee('Tren Presensi 30 Hari')
        ->assertSee('Siswa per Tingkat')
        ->assertSee('PPDB per Jalur')
        ->assertSee('Keterisian Nilai per Mapel')
        ->assertSee('Kesiapan Rapor per Rombel')
        ->assertSee('grafik-tren', false);
});

test('wali melihat rombelnya dan jadwal hari ini', function () {
    Jadwal::create([
        'tahun_ajaran_id' => $this->rombelA->tahun_ajaran_id,
        'rombel_id' => $this->rombelA->id,
        'hari' => 'rabu',
        'jam_mulai' => '08:00',
        'jam_selesai' => '09:00',
        'jenis' => 'mapel',
        'mapel_id' => $this->mtk->id,
        'pengajar_user_id' => $this->waliA->id,
    ]);

    $response = $this->actingAs($this->waliA)->get('/dashboard');

    $response->assertOk()
        ->assertSee('4A')
        ->assertSee('MTK')
        ->assertDontSee('Kelas 4B')
        ->assertViewHas('rombel', fn (Rombel $rombel) => $rombel->is($this->rombelA));
});

test('wali belum mengisi absensi hari ini terlihat', function () {
    $response = $this->actingAs($this->waliA)->get('/dashboard');

    $response->assertOk()->assertSee('Belum diisi');
});

test('mapel melihat jadwal mengajarnya hari ini', function () {
    $mapel = User::factory()->create(['role' => 'guru_mapel']);
    Jadwal::create([
        'tahun_ajaran_id' => $this->rombelA->tahun_ajaran_id,
        'rombel_id' => $this->rombelA->id,
        'hari' => 'rabu',
        'jam_mulai' => '08:00',
        'jam_selesai' => '09:00',
        'jenis' => 'mapel',
        'mapel_id' => $this->mtk->id,
        'pengajar_user_id' => $mapel->id,
    ]);

    $this->actingAs($mapel)->get('/dashboard')
        ->assertOk()
        ->assertSee('Matematika')
        ->assertSee('4A');
});
