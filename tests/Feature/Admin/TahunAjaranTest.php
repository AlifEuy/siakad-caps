<?php

use App\Models\TahunAjaran;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('admin bisa membuat periode tahun ajaran beserta semester dan tanggal', function () {
    $response = $this->actingAs($this->admin)->post('/admin/tahun-ajaran', [
        'nama' => '2025/2026',
        'semester' => 'ganjil',
        'tanggal_mulai' => '2025-07-01',
        'tanggal_selesai' => '2025-12-31',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/tahun-ajaran');

    $tahun = TahunAjaran::where('nama', '2025/2026')->first();

    expect($tahun->semester)->toBe('ganjil');
});

test('nama semester dan tanggal divalidasi', function () {
    $response = $this->actingAs($this->admin)->from('/admin/tahun-ajaran')->post('/admin/tahun-ajaran', [
        'nama' => '2025-2026',
        'semester' => 'caturwulan',
        'tanggal_mulai' => '2025-12-31',
        'tanggal_selesai' => '2025-07-01',
    ]);

    $response->assertSessionHasErrors(['nama', 'semester', 'tanggal_selesai']);
});

test('kombinasi tahun dan semester tidak boleh ganda', function () {
    TahunAjaran::create([
        'nama' => '2025/2026',
        'semester' => 'ganjil',
        'tanggal_mulai' => '2025-07-01',
        'tanggal_selesai' => '2025-12-31',
    ]);

    $response = $this->actingAs($this->admin)->from('/admin/tahun-ajaran')->post('/admin/tahun-ajaran', [
        'nama' => '2025/2026',
        'semester' => 'ganjil',
        'tanggal_mulai' => '2025-07-01',
        'tanggal_selesai' => '2025-12-31',
    ]);

    $response->assertSessionHasErrors('nama');

    $boleh = $this->actingAs($this->admin)->post('/admin/tahun-ajaran', [
        'nama' => '2025/2026',
        'semester' => 'genap',
        'tanggal_mulai' => '2026-01-01',
        'tanggal_selesai' => '2026-06-30',
    ]);

    $boleh->assertSessionHasNoErrors();
});

test('hanya satu periode yang aktif', function () {
    $lama = TahunAjaran::create(['nama' => '2024/2025', 'semester' => 'genap', 'aktif' => true]);
    $baru = TahunAjaran::create(['nama' => '2025/2026', 'semester' => 'ganjil']);

    $this->actingAs($this->admin)->patch("/admin/tahun-ajaran/{$baru->id}/aktif");

    expect($baru->refresh()->aktif)->toBeTrue()
        ->and($lama->refresh()->aktif)->toBeFalse()
        ->and(TahunAjaran::aktif()?->id)->toBe($baru->id);
});

test('hapus ditolak dengan alasan spesifik', function () {
    $aktif = TahunAjaran::create(['nama' => '2025/2026', 'semester' => 'ganjil', 'aktif' => true]);

    $response = $this->actingAs($this->admin)->from('/admin/tahun-ajaran')->delete("/admin/tahun-ajaran/{$aktif->id}");

    $response->assertSessionHasErrors('tahun');
    expect(TahunAjaran::find($aktif->id))->not->toBeNull();

    $berisi = TahunAjaran::create(['nama' => '2024/2025', 'semester' => 'ganjil']);
    $wali = User::factory()->create(['role' => 'guru_kelas']);
    $berisi->rombel()->create(['tingkat' => 1, 'nama' => '1A', 'wali_user_id' => $wali->id]);

    $response = $this->actingAs($this->admin)->from('/admin/tahun-ajaran')->delete("/admin/tahun-ajaran/{$berisi->id}");

    $response->assertSessionHasErrors('tahun');
});

test('halaman detail menampilkan ringkasan', function () {
    $tahun = TahunAjaran::create(['nama' => '2025/2026', 'semester' => 'ganjil']);

    $this->actingAs($this->admin)->get("/admin/tahun-ajaran/{$tahun->id}")
        ->assertOk()
        ->assertSee('2025/2026');
});

test('guru tidak bisa mengelola tahun ajaran', function () {
    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $this->actingAs($guru)->get('/admin/tahun-ajaran')->assertForbidden();
    $this->actingAs($guru)->post('/admin/tahun-ajaran', ['nama' => '2025/2026'])->assertForbidden();
});
