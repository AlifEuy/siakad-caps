<?php

use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->tahun = TahunAjaran::create(['nama' => '2025/2026']);
    $this->wali = User::factory()->create(['role' => 'guru_kelas']);
});

test('admin bisa membuat rombel dengan wali', function () {
    $response = $this->actingAs($this->admin)->post('/admin/rombel', [
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 1,
        'nama' => '1A',
        'wali_user_id' => $this->wali->id,
        'kapasitas' => 28,
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/rombel');
    expect(Rombel::where('nama', '1A')->exists())->toBeTrue();
});

test('wali harus guru kelas', function () {
    $mapel = User::factory()->create(['role' => 'guru_mapel']);

    $response = $this->actingAs($this->admin)->from('/admin/rombel')->post('/admin/rombel', [
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 1,
        'nama' => '1A',
        'wali_user_id' => $mapel->id,
    ]);

    $response->assertSessionHasErrors('wali_user_id');
});

test('satu guru hanya wali satu rombel per tahun ajaran', function () {
    Rombel::create([
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 1,
        'nama' => '1A',
        'wali_user_id' => $this->wali->id,
    ]);

    $response = $this->actingAs($this->admin)->from('/admin/rombel')->post('/admin/rombel', [
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 2,
        'nama' => '2A',
        'wali_user_id' => $this->wali->id,
    ]);

    $response->assertSessionHasErrors('wali_user_id');

    $tahunLain = TahunAjaran::create(['nama' => '2026/2027']);
    $boleh = $this->actingAs($this->admin)->post('/admin/rombel', [
        'tahun_ajaran_id' => $tahunLain->id,
        'tingkat' => 2,
        'nama' => '2A',
        'wali_user_id' => $this->wali->id,
    ]);

    $boleh->assertSessionHasNoErrors();
});

test('nama rombel unik per tingkat per tahun', function () {
    $wali2 = User::factory()->create(['role' => 'guru_kelas']);
    Rombel::create([
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 1,
        'nama' => '1A',
        'wali_user_id' => $this->wali->id,
    ]);

    $response = $this->actingAs($this->admin)->from('/admin/rombel')->post('/admin/rombel', [
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 1,
        'nama' => '1A',
        'wali_user_id' => $wali2->id,
    ]);

    $response->assertSessionHasErrors('nama');
});

test('rombel berisi siswa tidak bisa dihapus', function () {
    $rombel = Rombel::create([
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 1,
        'nama' => '1A',
        'wali_user_id' => $this->wali->id,
    ]);
    $rombel->siswa()->create([
        'nis' => '001',
        'nisn' => '1234567890',
        'nama' => 'Anak Uji',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
    ]);

    $response = $this->actingAs($this->admin)->delete("/admin/rombel/{$rombel->id}");

    $response->assertSessionHasErrors();
    expect(Rombel::find($rombel->id))->not->toBeNull();
});
