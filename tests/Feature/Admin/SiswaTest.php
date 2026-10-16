<?php

use App\Models\Absensi;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $tahun = TahunAjaran::create(['nama' => '2025/2026']);
    $wali = User::factory()->create(['role' => 'guru_kelas']);
    $this->rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 1,
        'nama' => '1A',
        'wali_user_id' => $wali->id,
    ]);
});

test('admin bisa membuat siswa dengan ortu yang sudah ada', function () {
    $ortu = User::factory()->create(['role' => 'orang_tua']);

    $response = $this->actingAs($this->admin)->post('/admin/siswa', [
        'nis' => '001',
        'nisn' => '1234567890',
        'nama' => 'Anak Uji',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
        'rombel_id' => $this->rombel->id,
        'ortu_user_id' => $ortu->id,
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/siswa');

    $siswa = Siswa::where('nis', '001')->first();

    expect($siswa->ortu_user_id)->toBe($ortu->id)
        ->and($siswa->rombel_id)->toBe($this->rombel->id);
});

test('admin bisa membuat siswa sekaligus akun ortu baru', function () {
    $response = $this->actingAs($this->admin)->post('/admin/siswa', [
        'nis' => '002',
        'nisn' => '1234567891',
        'nama' => 'Anak Baru',
        'jk' => 'P',
        'tanggal_lahir' => '2018-06-01',
        'rombel_id' => $this->rombel->id,
        'ortu_nama' => 'Bambang Pratama',
        'ortu_username' => 'bambang.p',
        'ortu_email' => 'bambang@example.com',
        'ortu_password' => 'rahasia-awal-123',
        'ortu_password_confirmation' => 'rahasia-awal-123',
    ]);

    $response->assertSessionHasNoErrors();

    $ortu = User::where('username', 'bambang.p')->first();

    expect($ortu)->not->toBeNull()->and($ortu->role)->toBe('orang_tua');
    expect(Siswa::where('nis', '002')->first()->ortu_user_id)->toBe($ortu->id);
});

test('nis nisn jk dan tanggal lahir divalidasi', function () {
    Siswa::create([
        'nis' => '001',
        'nisn' => '1234567890',
        'nama' => 'Lama',
        'jk' => 'L',
        'tanggal_lahir' => '2018-01-01',
    ]);

    $response = $this->actingAs($this->admin)->from('/admin/siswa')->post('/admin/siswa', [
        'nis' => '001',
        'nisn' => '123',
        'nama' => 'Baru',
        'jk' => 'X',
        'tanggal_lahir' => 'besok',
    ]);

    $response->assertSessionHasErrors(['nis', 'nisn', 'jk', 'tanggal_lahir']);
});

test('ortu tertaut harus akun orang tua', function () {
    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $response = $this->actingAs($this->admin)->from('/admin/siswa')->post('/admin/siswa', [
        'nis' => '003',
        'nisn' => '1234567892',
        'nama' => 'Anak Uji',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
        'ortu_user_id' => $guru->id,
    ]);

    $response->assertSessionHasErrors('ortu_user_id');
});

function buatSiswaStatus(): Siswa
{
    return Siswa::create([
        'nis' => '010',
        'nama' => 'Anak Status',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
        'rombel_id' => Rombel::first()->id,
    ]);
}

test('toggle menonaktifkan dan mengaktifkan siswa', function () {
    $siswa = buatSiswaStatus();

    $this->actingAs($this->admin)->patch("/admin/siswa/{$siswa->id}/status", ['status' => 'nonaktif'])
        ->assertSessionHasNoErrors();

    expect($siswa->refresh()->status)->toBe('nonaktif');

    $this->actingAs($this->admin)->patch("/admin/siswa/{$siswa->id}/status", ['status' => 'aktif'])
        ->assertSessionHasNoErrors();

    expect($siswa->refresh()->status)->toBe('aktif');
});

test('status lulus tertutup jalur manual', function () {
    $siswa = buatSiswaStatus();

    $this->actingAs($this->admin)->from("/admin/siswa/{$siswa->id}/edit")->put("/admin/siswa/{$siswa->id}", [
        'nis' => '010',
        'nama' => 'Anak Status',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
        'rombel_id' => Rombel::first()->id,
        'status' => 'lulus',
    ])->assertSessionHasErrors('status');

    expect($siswa->refresh()->status)->toBe('aktif');
});

test('filter status dan tahun menyaring daftar', function () {
    buatSiswaStatus();
    Siswa::create([
        'nis' => '011',
        'nama' => 'Anak Nonaktif',
        'jk' => 'P',
        'tanggal_lahir' => '2018-06-01',
        'rombel_id' => Rombel::first()->id,
        'status' => 'nonaktif',
    ]);

    $this->actingAs($this->admin)->get('/admin/siswa/tabel?status=nonaktif')
        ->assertOk()
        ->assertSee('Anak Nonaktif')
        ->assertDontSee('Anak Status');

    $this->actingAs($this->admin)->get('/admin/siswa')
        ->assertOk()
        ->assertSee("initTabelData('#tabel-siswa'", false);
});

test('dropdown rombel form hanya tahun aktif', function () {
    $aktif = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'ganjil',
        'tanggal_mulai' => '2026-07-01',
        'tanggal_selesai' => '2026-12-31',
        'aktif' => true,
    ]);
    $wali = User::factory()->create(['role' => 'guru_kelas']);
    $baru = Rombel::create([
        'tahun_ajaran_id' => $aktif->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => $wali->id,
    ]);

    $html = $this->actingAs($this->admin)->get('/admin/siswa/create')->getContent();

    expect($html)->toContain('value="'.$baru->id.'"');
});

test('hapus anak terakhir ikut menghapus akun ortu', function () {
    $ortu = User::factory()->create(['role' => 'orang_tua']);
    $siswa = Siswa::create([
        'nis' => '020',
        'nama' => 'Anak Terakhir',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
        'rombel_id' => Rombel::first()->id,
        'ortu_user_id' => $ortu->id,
    ]);

    $this->actingAs($this->admin)->delete("/admin/siswa/{$siswa->id}")->assertSessionHasNoErrors();

    expect(Siswa::find($siswa->id))->toBeNull()
        ->and(User::find($ortu->id))->toBeNull();
});

test('hapus mempertahankan ortu yang masih punya anak', function () {
    $ortu = User::factory()->create(['role' => 'orang_tua']);

    foreach (['021', '022'] as $nis) {
        Siswa::create([
            'nis' => $nis,
            'nama' => "Anak {$nis}",
            'jk' => 'L',
            'tanggal_lahir' => '2018-05-01',
            'rombel_id' => Rombel::first()->id,
            'ortu_user_id' => $ortu->id,
        ]);
    }

    $hapus = Siswa::where('nis', '021')->first();
    $this->actingAs($this->admin)->delete("/admin/siswa/{$hapus->id}")->assertSessionHasNoErrors();

    expect(Siswa::find($hapus->id))->toBeNull()
        ->and(User::find($ortu->id))->not->toBeNull();
});

test('hapus diblokir bila siswa sudah berdata akademik', function () {
    $siswa = Siswa::create([
        'nis' => '023',
        'nama' => 'Anak Berdata',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
        'rombel_id' => Rombel::first()->id,
    ]);
    Absensi::create([
        'rombel_id' => Rombel::first()->id,
        'siswa_id' => $siswa->id,
        'tanggal' => '2026-08-04',
        'status' => 'hadir',
    ]);

    $this->actingAs($this->admin)->from('/admin/siswa')->delete("/admin/siswa/{$siswa->id}")
        ->assertSessionHasErrors('siswa');

    expect(Siswa::find($siswa->id))->not->toBeNull();
});
