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

test('badge status hijau hanya untuk aktif dan tabel memakai datatables', function () {
    User::factory()->create(['role' => 'guru_kelas', 'name' => 'Si Aktif']);
    User::factory()->create(['role' => 'guru_kelas', 'name' => 'Si Nonaktif', 'is_active' => false]);

    $html = $this->actingAs($this->admin)->get('/admin/guru')->getContent();

    expect($html)->toContain('bg-green-100')
        ->and($html)->toContain("initTabelData('#tabel-guru'");
});
