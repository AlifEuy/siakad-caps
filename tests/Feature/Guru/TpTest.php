<?php

use App\Models\Cp;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\Tp;
use App\Models\User;

beforeEach(function () {
    $this->guru = User::factory()->create(['role' => 'guru_kelas']);
    Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
    $pai = Mapel::create(['kode' => 'PAI', 'nama' => 'Pendidikan Agama Islam', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
    $tahun = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'ganjil',
        'tanggal_mulai' => '2026-07-01',
        'tanggal_selesai' => '2026-12-31',
        'aktif' => true,
    ]);
    $rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => $this->guru->id,
    ]);
    $guruPai = User::factory()->create(['role' => 'guru_mapel']);
    Jadwal::create([
        'tahun_ajaran_id' => $tahun->id,
        'rombel_id' => $rombel->id,
        'hari' => 'senin',
        'jam_mulai' => '07:00',
        'jam_selesai' => '07:35',
        'jenis' => 'mapel',
        'mapel_id' => Mapel::where('kode', 'MTK')->first()->id,
        'pengajar_user_id' => $this->guru->id,
    ]);
    // PAI sudah ada guru khususnya, jadi di luar ampu wali.
    Jadwal::create([
        'tahun_ajaran_id' => $tahun->id,
        'rombel_id' => $rombel->id,
        'hari' => 'senin',
        'jam_mulai' => '07:35',
        'jam_selesai' => '08:10',
        'jenis' => 'mapel',
        'mapel_id' => $pai->id,
        'pengajar_user_id' => $guruPai->id,
    ]);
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

test('guru tidak bisa membuat TP mapel yang tidak diampu', function () {
    $pai = Mapel::where('kode', 'PAI')->first();

    $this->actingAs($this->guru)->from('/guru/tp/create')->post('/guru/tp', [
        'mapel_id' => $pai->id,
        'fase' => 'B',
        'urutan' => 1,
        'kompetensi' => 'Hafalan doa',
        'ambang' => 70,
        'perlu_bimbingan' => 'PB',
        'cukup' => 'C',
        'baik' => 'B',
        'sangat_baik' => 'SB',
    ])->assertSessionHasErrors('mapel_id');

    expect(Tp::count())->toBe(0);
});

test('guru tidak bisa ubah hapus TP mapel lain', function () {
    $pai = Mapel::where('kode', 'PAI')->first();
    $tp = Tp::create(['mapel_id' => $pai->id, 'fase' => 'B', 'urutan' => 1, 'kompetensi' => 'Hafalan doa']);

    $this->actingAs($this->guru)->get("/guru/tp/{$tp->id}/edit")->assertForbidden();
    $this->actingAs($this->guru)->delete("/guru/tp/{$tp->id}")->assertForbidden();

    expect(Tp::count())->toBe(1);
});
