<?php

use App\Models\Cp;
use App\Models\Mapel;
use App\Models\Tp;
use App\Models\User;

beforeEach(function () {
    $this->guru = User::factory()->create(['role' => 'guru_kelas']);
    Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
});

test('guru bisa mengelola TP mapel', function () {
    $response = $this->actingAs($this->guru)->post('/guru/tp', [
        'mapel_id' => Mapel::first()->id,
        'fase' => 'A',
        'urutan' => 1,
        'kompetensi' => 'Membilang sampai 100',
        'ambang' => 70,
        'perlu_bimbingan' => 'PB',
        'cukup' => 'C',
        'baik' => 'B',
        'sangat_baik' => 'SB',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/guru/tp');
    expect(Tp::count())->toBe(1);
});

test('guru melihat CP sebagai referensi read-only', function () {
    Cp::create([
        'mapel_id' => Mapel::first()->id,
        'fase' => 'A',
        'teks' => 'Acuan capaian fase A.',
    ]);

    $this->actingAs($this->guru)->get('/guru/tp')
        ->assertOk()
        ->assertSee('Acuan capaian fase A.');
});

test('orang tua tidak bisa membuka TP', function () {
    $ortu = User::factory()->create(['role' => 'orang_tua']);

    $this->actingAs($ortu)->get('/guru/tp')->assertForbidden();
    $this->actingAs($ortu)->get('/admin/tp')->assertForbidden();
});

test('filter guru memuat parsial tabel', function () {
    $this->actingAs($this->guru)->get('/guru/tp/tabel?mapel_id='.Mapel::first()->id)
        ->assertOk()
        ->assertDontSee('Tambah TP');
});
