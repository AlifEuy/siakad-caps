<?php

use App\Models\Cp;
use App\Models\Mapel;
use App\Models\Tp;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->mtk = Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
});

function tpLengkap(array $extra = []): array
{
    return [
        'mapel_id' => Mapel::first()->id,
        'fase' => 'B',
        'urutan' => 1,
        'kompetensi' => 'Melakukan operasi perkalian',
        'lingkup_materi' => 'Perkalian 1-10',
        'ambang' => 70,
        'perlu_bimbingan' => 'Perlu bimbingan intensif',
        'cukup' => 'Cukup dengan bantuan',
        'baik' => 'Baik dan mandiri',
        'sangat_baik' => 'Sangat baik dan teliti',
        ...$extra,
    ];
}

test('admin bisa membuat TP beserta KKTP', function () {
    $response = $this->actingAs($this->admin)->post('/admin/tp', tpLengkap());

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/tp');

    $tp = Tp::first();

    expect($tp->kompetensi)->toBe('Melakukan operasi perkalian')
        ->and($tp->kktp->ambang)->toBe(70)
        ->and($tp->kktp->sangat_baik)->toBe('Sangat baik dan teliti');
});

test('fase di luar rentang mapel ditolak', function () {
    $ipas = Mapel::create(['kode' => 'IPAS', 'nama' => 'IPAS', 'tingkat_dari' => 3, 'tingkat_sampai' => 6]);

    $response = $this->actingAs($this->admin)->from('/admin/tp')->post('/admin/tp', tpLengkap([
        'mapel_id' => $ipas->id,
        'fase' => 'A',
    ]));

    $response->assertSessionHasErrors('fase');
});

test('ambang di luar 0-100 ditolak', function () {
    $response = $this->actingAs($this->admin)->from('/admin/tp')->post('/admin/tp', tpLengkap(['ambang' => 120]));

    $response->assertSessionHasErrors('ambang');
});

test('admin bisa mengubah TP dan KKTP', function () {
    $this->actingAs($this->admin)->post('/admin/tp', tpLengkap());
    $tp = Tp::first();

    $response = $this->actingAs($this->admin)->put("/admin/tp/{$tp->id}", tpLengkap([
        'kompetensi' => 'Melakukan operasi pembagian',
        'ambang' => 75,
    ]));

    $response->assertSessionHasNoErrors();
    expect($tp->refresh()->kompetensi)->toBe('Melakukan operasi pembagian')
        ->and($tp->kktp->ambang)->toBe(75);
});

test('admin bisa mengelola CP acuan', function () {
    $response = $this->actingAs($this->admin)->post('/admin/cp', [
        'mapel_id' => $this->mtk->id,
        'fase' => 'B',
        'teks' => 'Peserta didik dapat melakukan operasi hitung.',
    ]);

    $response->assertSessionHasNoErrors();
    expect(Cp::count())->toBe(1);
});

test('guru tidak bisa mengelola CP', function () {
    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $this->actingAs($guru)->get('/admin/cp')->assertForbidden();
    $this->actingAs($guru)->post('/admin/cp', [])->assertForbidden();
});

test('filter mapel memuat ulang parsial tanpa reload', function () {
    $mtk = Mapel::where('kode', 'MTK')->first() ?? Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
    Tp::create(['mapel_id' => $mtk->id, 'fase' => 'B', 'urutan' => 1, 'kompetensi' => 'Perkalian']);

    $this->actingAs($this->admin)->get('/admin/tp/tabel?mapel_id='.$mtk->id)
        ->assertOk()
        ->assertSee('Perkalian')
        ->assertDontSee('Tambah TP');
});
