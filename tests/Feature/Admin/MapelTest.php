<?php

use App\Models\Mapel;
use App\Models\User;
use Database\Seeders\MapelSeeder;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('seeder menyediakan struktur merdeka yang benar', function () {
    $this->seed(MapelSeeder::class);

    $ipas = Mapel::where('nama', 'IPAS')->first();
    $inggris = Mapel::where('nama', 'Bahasa Inggris')->first();

    expect($ipas->berlakuUntukTingkat(2))->toBeFalse()
        ->and($ipas->berlakuUntukTingkat(3))->toBeTrue()
        ->and($inggris->berlakuUntukTingkat(2))->toBeFalse()
        ->and($inggris->berlakuUntukTingkat(3))->toBeTrue();
});

test('admin bisa menambah muatan lokal', function () {
    $response = $this->actingAs($this->admin)->post('/admin/mapel', [
        'kode' => 'BJW',
        'nama' => 'Bahasa Jawa',
        'tingkat_dari' => 1,
        'tingkat_sampai' => 6,
        'is_mulok' => true,
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/mapel');
    expect(Mapel::where('kode', 'BJW')->exists())->toBeTrue();
});

test('kode dan nama harus unik', function () {
    Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);

    $response = $this->actingAs($this->admin)->from('/admin/mapel')->post('/admin/mapel', [
        'kode' => 'MTK',
        'nama' => 'Matematika',
        'tingkat_dari' => 1,
        'tingkat_sampai' => 6,
    ]);

    $response->assertSessionHasErrors(['kode', 'nama']);
});

test('rentang tingkat yang salah ditolak', function () {
    $response = $this->actingAs($this->admin)->from('/admin/mapel')->post('/admin/mapel', [
        'kode' => 'ANH',
        'nama' => 'Aneh',
        'tingkat_dari' => 5,
        'tingkat_sampai' => 2,
    ]);

    $response->assertSessionHasErrors('tingkat_sampai');

    $response = $this->actingAs($this->admin)->from('/admin/mapel')->post('/admin/mapel', [
        'kode' => 'ANH',
        'nama' => 'Aneh',
        'tingkat_dari' => 0,
        'tingkat_sampai' => 7,
    ]);

    $response->assertSessionHasErrors(['tingkat_dari', 'tingkat_sampai']);
});

test('guru tidak bisa mengelola mapel', function () {
    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $this->actingAs($guru)->get('/admin/mapel')->assertForbidden();
});
