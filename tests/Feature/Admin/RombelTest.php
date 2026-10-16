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
        'nama' => '1',
        'wali_user_id' => $this->wali->id,
        'kapasitas' => 28,
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/rombel');
    expect(Rombel::where('nama', '1')->exists())->toBeTrue();
});

test('wali harus guru kelas', function () {
    $mapel = User::factory()->create(['role' => 'guru_mapel']);

    $response = $this->actingAs($this->admin)->from('/admin/rombel')->post('/admin/rombel', [
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 1,
        'nama' => '1',
        'wali_user_id' => $mapel->id,
    ]);

    $response->assertSessionHasErrors('wali_user_id');
});

test('satu guru hanya wali satu rombel per tahun ajaran', function () {
    Rombel::create([
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 1,
        'nama' => '1',
        'wali_user_id' => $this->wali->id,
    ]);

    $response = $this->actingAs($this->admin)->from('/admin/rombel')->post('/admin/rombel', [
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 2,
        'nama' => '2',
        'wali_user_id' => $this->wali->id,
    ]);

    $response->assertSessionHasErrors('wali_user_id');

    $tahunLain = TahunAjaran::create(['nama' => '2026/2027']);
    $boleh = $this->actingAs($this->admin)->post('/admin/rombel', [
        'tahun_ajaran_id' => $tahunLain->id,
        'tingkat' => 2,
        'nama' => '2',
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
    Rombel::create([
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 1,
        'nama' => '1B',
        'wali_user_id' => $wali2->id,
    ]);

    $wali3 = User::factory()->create(['role' => 'guru_kelas']);
    $response = $this->actingAs($this->admin)->from('/admin/rombel')->post('/admin/rombel', [
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 1,
        'nama' => '1A',
        'wali_user_id' => $wali3->id,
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

function paketRombel(array $extra = []): array
{
    return [
        'tahun_ajaran_id' => TahunAjaran::first()->id,
        'tingkat' => 4,
        'nama' => '4',
        'wali_user_id' => User::factory()->create(['role' => 'guru_kelas'])->id,
        'kapasitas' => 28,
        ...$extra,
    ];
}

test('kelas tunggal cukup angka tingkat', function () {
    $this->actingAs($this->admin)->post('/admin/rombel', paketRombel())->assertSessionHasNoErrors();

    expect(Rombel::where('nama', '4')->exists())->toBeTrue();
});

test('kelas kedua menormalkan huruf dan me-rename yang lama', function () {
    $this->actingAs($this->admin)->post('/admin/rombel', paketRombel());

    $this->actingAs($this->admin)->post('/admin/rombel', paketRombel(['nama' => 'b']))
        ->assertSessionHasNoErrors();

    expect(Rombel::where('nama', '4A')->exists())->toBeTrue()
        ->and(Rombel::where('nama', '4B')->exists())->toBeTrue()
        ->and(Rombel::where('nama', '4')->exists())->toBeFalse();
});

test('form create membawa peta nama dan label tahun lengkap', function () {
    $this->actingAs($this->admin)->get('/admin/rombel/create')
        ->assertOk()
        ->assertSee('data-peta-nama', false)
        ->assertSee('data-wali-terisi', false);
});

test('format nama di luar aturan ditolak', function () {
    $this->actingAs($this->admin)->from('/admin/rombel/create')->post('/admin/rombel', paketRombel(['nama' => '4AB']))
        ->assertSessionHasErrors('nama');

    $this->actingAs($this->admin)->from('/admin/rombel/create')->post('/admin/rombel', paketRombel(['nama' => '5A']))
        ->assertSessionHasErrors('nama');

    $this->actingAs($this->admin)->post('/admin/rombel', paketRombel())->assertSessionHasNoErrors();

    $this->actingAs($this->admin)->from('/admin/rombel/create')->post('/admin/rombel', paketRombel(['nama' => '4']))
        ->assertSessionHasErrors('nama');

    expect(Rombel::count())->toBe(1);
});
