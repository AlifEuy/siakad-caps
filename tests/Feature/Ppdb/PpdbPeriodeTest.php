<?php

use App\Models\PpdbPeriode;
use App\Models\TahunAjaran;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->tahun = TahunAjaran::create(['nama' => '2026/2027']);
});

test('admin bisa membuat periode ppdb', function () {
    $response = $this->actingAs($this->admin)->post('/admin/ppdb-periode', [
        'tahun_ajaran_id' => $this->tahun->id,
        'nama' => 'Gelombang 1',
        'tanggal_mulai' => '2026-05-01',
        'tanggal_selesai' => '2026-06-30',
        'kuota' => 140,
        'kuota_zonasi' => 98,
        'kuota_afirmasi' => 21,
        'kuota_pindah' => 7,
        'usia_minimal_tahun' => 6,
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/ppdb-periode');
    expect(PpdbPeriode::where('nama', 'Gelombang 1')->exists())->toBeTrue();
});

test('tanggal dan kuota jalur divalidasi', function () {
    $response = $this->actingAs($this->admin)->from('/admin/ppdb-periode')->post('/admin/ppdb-periode', [
        'tahun_ajaran_id' => $this->tahun->id,
        'nama' => 'Gelombang 1',
        'tanggal_mulai' => '2026-06-30',
        'tanggal_selesai' => '2026-05-01',
        'kuota' => 100,
        'kuota_zonasi' => 70,
        'kuota_afirmasi' => 20,
        'kuota_pindah' => 20,
        'usia_minimal_tahun' => 6,
    ]);

    $response->assertSessionHasErrors(['tanggal_selesai', 'kuota_zonasi']);
});

test('guru tidak bisa mengelola periode', function () {
    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $this->actingAs($guru)->get('/admin/ppdb-periode')->assertForbidden();
});

test('form create periode memilih tahun identitas saat semester genap aktif', function () {
    $genap = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'genap',
        'tanggal_mulai' => '2027-01-01',
        'tanggal_selesai' => '2027-06-30',
    ]);
    TahunAjaran::switchActiveTo($genap);

    $html = $this->actingAs($this->admin)->get('/admin/ppdb-periode/create')
        ->assertOk()
        ->getContent();

    expect($html)->toMatch('/<option value="'.$this->tahun->id.'"[^>]*\bselected\b/');
});

test('halaman edit periode bisa dibuka', function () {
    $periode = PpdbPeriode::create([
        'tahun_ajaran_id' => $this->tahun->id,
        'nama' => 'Gelombang 1',
        'tanggal_mulai' => '2026-05-01',
        'tanggal_selesai' => '2026-06-30',
        'kuota' => 140,
        'kuota_zonasi' => 98,
        'kuota_afirmasi' => 21,
        'kuota_pindah' => 7,
        'usia_minimal_tahun' => 6,
    ]);

    $this->actingAs($this->admin)->get("/admin/ppdb-periode/{$periode->id}/edit")
        ->assertOk()
        ->assertSee('Gelombang 1');
});

test('form create dan edit menampilkan info sisa kuota dinamis', function () {
    $periode = PpdbPeriode::create([
        'tahun_ajaran_id' => $this->tahun->id,
        'nama' => 'Gelombang 1',
        'tanggal_mulai' => '2026-05-01',
        'tanggal_selesai' => '2026-06-30',
        'kuota' => 140,
        'kuota_zonasi' => 98,
        'kuota_afirmasi' => 21,
        'kuota_pindah' => 7,
        'usia_minimal_tahun' => 6,
    ]);

    foreach (['/admin/ppdb-periode/create', "/admin/ppdb-periode/{$periode->id}/edit"] as $url) {
        $this->actingAs($this->admin)->get($url)
            ->assertOk()
            ->assertSee('id="sisa-kuota"', false)
            ->assertSee('Sisa kuota:', false);
    }
});
