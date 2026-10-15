<?php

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
