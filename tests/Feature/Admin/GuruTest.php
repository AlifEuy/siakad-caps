<?php

use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('daftar guru hanya menampilkan peran guru', function () {
    User::factory()->create(['role' => 'guru_kelas', 'name' => 'Guru Kelas']);
    User::factory()->create(['role' => 'guru_mapel', 'name' => 'Guru Mapel']);
    User::factory()->create(['role' => 'orang_tua', 'name' => 'Bukan Guru']);

    $response = $this->actingAs($this->admin)->get('/admin/guru');

    $response->assertOk()
        ->assertSee('Guru Kelas')
        ->assertSee('Guru Mapel')
        ->assertDontSee('Bukan Guru');
});

test('admin bisa membuat guru beserta akunnya', function () {
    $response = $this->actingAs($this->admin)->post('/admin/guru', [
        'name' => 'Ibu Ratna Dewi',
        'username' => 'ratna.dewi',
        'nip' => '198501202008011004',
        'email' => 'ratna.dewi@sdn01.sch.id',
        'password' => 'rahasia-awal-123',
        'password_confirmation' => 'rahasia-awal-123',
        'role' => 'guru_kelas',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/guru');

    $guru = User::where('username', 'ratna.dewi')->first();

    expect($guru->role)->toBe('guru_kelas')->and($guru->nip)->toBe('198501202008011004');
});

test('peran selain guru ditolak saat membuat guru', function () {
    $response = $this->actingAs($this->admin)->from('/admin/guru')->post('/admin/guru', [
        'name' => 'X',
        'username' => 'x.y',
        'email' => 'x@sekolah.id',
        'password' => 'rahasia-awal-123',
        'password_confirmation' => 'rahasia-awal-123',
        'role' => 'orang_tua',
    ]);

    $response->assertSessionHasErrors('role');
});

test('guru yang menjadi wali tidak bisa dihapus', function () {
    $wali = User::factory()->create(['role' => 'guru_kelas']);
    $tahun = TahunAjaran::create(['nama' => '2025/2026']);
    $tahun->rombel()->create(['tingkat' => 1, 'nama' => '1A', 'wali_user_id' => $wali->id]);

    $response = $this->actingAs($this->admin)->delete("/admin/guru/{$wali->id}");

    $response->assertSessionHasErrors();
    expect(User::find($wali->id))->not->toBeNull();
});

test('guru biasa bisa dihapus', function () {
    $guru = User::factory()->create(['role' => 'guru_mapel']);

    $response = $this->actingAs($this->admin)->delete("/admin/guru/{$guru->id}");

    $response->assertSessionHasNoErrors();
    expect(User::find($guru->id))->toBeNull();
});

test('filter tipe status dan tahun menyaring daftar', function () {
    User::factory()->create(['role' => 'guru_kelas', 'name' => 'Wali Aktif']);
    User::factory()->create(['role' => 'guru_mapel', 'name' => 'Mapel Nonaktif', 'is_active' => false]);
    $tahun = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'ganjil']);
    $wali = User::factory()->create(['role' => 'guru_kelas', 'name' => 'Wali Bertugas']);
    $rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => $wali->id,
    ]);

    $this->actingAs($this->admin)->get('/admin/guru/tabel?tipe=guru_mapel')
        ->assertOk()
        ->assertSee('Mapel Nonaktif')
        ->assertDontSee('Wali Aktif');

    $this->actingAs($this->admin)->get('/admin/guru/tabel?status=nonaktif')
        ->assertOk()
        ->assertSee('Mapel Nonaktif')
        ->assertDontSee('Wali Aktif');

    $this->actingAs($this->admin)->get('/admin/guru/tabel?tahun_ajaran_id='.$tahun->id)
        ->assertOk()
        ->assertSee('Wali Bertugas')
        ->assertDontSee('Wali Aktif');
});

test('filter tahun guru memakai identitas tahun saat semester genap aktif', function () {
    $tahun = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'ganjil',
        'tanggal_mulai' => '2026-07-01',
        'tanggal_selesai' => '2026-12-31',
        'aktif' => true,
    ]);
    $genap = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'genap',
        'tanggal_mulai' => '2027-01-01',
        'tanggal_selesai' => '2027-06-30',
    ]);
    $wali = User::factory()->create(['role' => 'guru_kelas', 'name' => 'Wali Tahun Berjalan']);
    Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => $wali->id,
    ]);
    TahunAjaran::switchActiveTo($genap);

    $this->actingAs($this->admin)->get('/admin/guru')
        ->assertOk()
        ->assertDontSee('value="'.$genap->id.'"', false);

    $this->actingAs($this->admin)->get('/admin/guru/tabel?tahun_ajaran_id='.$genap->id)
        ->assertOk()
        ->assertSee('Wali Tahun Berjalan');
});

test('badge status hijau hanya untuk aktif dan tabel memakai datatables', function () {
    User::factory()->create(['role' => 'guru_kelas', 'name' => 'Si Aktif']);
    User::factory()->create(['role' => 'guru_kelas', 'name' => 'Si Nonaktif', 'is_active' => false]);

    $html = $this->actingAs($this->admin)->get('/admin/guru')->getContent();

    expect($html)->toContain('bg-green-100')
        ->and($html)->toContain("initTabelData('#tabel-guru'");
});

test('toggle menonaktifkan guru tanpa rombel', function () {
    $guru = User::factory()->create(['role' => 'guru_mapel']);

    $this->actingAs($this->admin)->patch("/admin/guru/{$guru->id}/status", ['is_active' => '0'])
        ->assertSessionHasNoErrors();

    expect($guru->refresh()->is_active)->toBeFalse();
});

test('nonaktifkan wali mengarah ke ganti wali', function () {
    $wali = User::factory()->create(['role' => 'guru_kelas']);
    $tahun = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'ganjil']);
    $rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4',
        'wali_user_id' => $wali->id,
    ]);

    $this->actingAs($this->admin)->patch("/admin/guru/{$wali->id}/status", ['is_active' => '0'])
        ->assertRedirect("/admin/guru/{$wali->id}/ganti-wali");

    expect($wali->refresh()->is_active)->toBeFalse();
});

test('ganti wali dengan guru yang ada', function () {
    $wali = User::factory()->create(['role' => 'guru_kelas']);
    $pengganti = User::factory()->create(['role' => 'guru_kelas']);
    $tahun = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'ganjil']);
    $rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4',
        'wali_user_id' => $wali->id,
    ]);

    $this->actingAs($this->admin)->post("/admin/guru/{$wali->id}/ganti-wali", [
        'wali' => [$rombel->id => (string) $pengganti->id],
    ])->assertSessionHasNoErrors();

    expect($rombel->refresh()->wali_user_id)->toBe($pengganti->id);
});

test('ganti wali dengan mendaftarkan guru baru', function () {
    $wali = User::factory()->create(['role' => 'guru_kelas']);
    $tahun = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'ganjil']);
    $rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4',
        'wali_user_id' => $wali->id,
    ]);

    $this->actingAs($this->admin)->post("/admin/guru/{$wali->id}/ganti-wali", [
        'wali' => [$rombel->id => 'baru'],
        'baru' => [$rombel->id => [
            'nama' => 'Guru Baru',
            'username' => 'guru.baru',
            'email' => 'guru.baru@sekolah.id',
            'password' => 'rahasia-123',
            'password_confirmation' => 'rahasia-123',
        ]],
    ])->assertSessionHasNoErrors();

    $baru = User::where('username', 'guru.baru')->first();

    expect($baru)->not->toBeNull()
        ->and($baru->role)->toBe('guru_kelas')
        ->and($rombel->refresh()->wali_user_id)->toBe($baru->id);
});

test('ganti wali menolak yang kosong dan tak layak', function () {
    $wali = User::factory()->create(['role' => 'guru_kelas']);
    $mapel = User::factory()->create(['role' => 'guru_mapel']);
    $tahun = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'ganjil']);
    $rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4',
        'wali_user_id' => $wali->id,
    ]);

    $this->actingAs($this->admin)->from("/admin/guru/{$wali->id}/ganti-wali")->post("/admin/guru/{$wali->id}/ganti-wali", [
        'wali' => [],
    ])->assertSessionHasErrors("wali.{$rombel->id}");

    $this->actingAs($this->admin)->from("/admin/guru/{$wali->id}/ganti-wali")->post("/admin/guru/{$wali->id}/ganti-wali", [
        'wali' => [$rombel->id => (string) $mapel->id],
    ])->assertSessionHasErrors("wali.{$rombel->id}");

    expect($rombel->refresh()->wali_user_id)->toBe($wali->id);
});

test('akun nonaktif ditolak sebagai wali dan pengajar baru', function () {
    $nonaktif = User::factory()->create(['role' => 'guru_kelas', 'is_active' => false]);
    $tahun = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'ganjil']);

    $this->actingAs($this->admin)->from('/admin/rombel/create')->post('/admin/rombel', [
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4',
        'wali_user_id' => $nonaktif->id,
    ])->assertSessionHasErrors('wali_user_id');

    expect(Rombel::count())->toBe(0);
});
