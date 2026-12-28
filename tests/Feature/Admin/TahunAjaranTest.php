<?php

use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Rombel;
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

function siapkanTahunPlusRombel(): array
{
    $ganjil = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'ganjil',
        'tanggal_mulai' => '2026-07-01',
        'tanggal_selesai' => '2026-12-31',
        'aktif' => true,
    ]);
    $baru = TahunAjaran::create([
        'nama' => '2027/2028',
        'semester' => 'ganjil',
        'tanggal_mulai' => '2027-07-01',
        'tanggal_selesai' => '2027-12-31',
    ]);
    $wali = User::factory()->create(['role' => 'guru_kelas']);
    $rombel = Rombel::create([
        'tahun_ajaran_id' => $ganjil->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => $wali->id,
    ]);
    $mtk = Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
    Jadwal::create([
        'tahun_ajaran_id' => $ganjil->id,
        'rombel_id' => $rombel->id,
        'hari' => 'senin',
        'jam_mulai' => '07:00',
        'jam_selesai' => '07:35',
        'jenis' => 'mapel',
        'mapel_id' => $mtk->id,
        'pengajar_user_id' => $wali->id,
    ]);

    return [$ganjil, $baru];
}

test('salin struktur menyalin rombel wali dan jadwal', function () {
    [$ganjil, $baru] = siapkanTahunPlusRombel();

    $this->actingAs($this->admin)->post('/admin/tahun-ajaran/salin', [
        'tahun_sumber_id' => $ganjil->id,
        'tahun_tujuan_id' => $baru->id,
    ])->assertSessionHasNoErrors();

    expect(Rombel::where('tahun_ajaran_id', $baru->id)->count())->toBe(1)
        ->and(Jadwal::where('tahun_ajaran_id', $baru->id)->count())->toBe(1)
        ->and(Rombel::where('tahun_ajaran_id', $ganjil->id)->count())->toBe(1);
});

test('salin struktur melewati rombel yang sudah ada', function () {
    [$ganjil, $baru] = siapkanTahunPlusRombel();

    Rombel::create([
        'tahun_ajaran_id' => $baru->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => User::factory()->create(['role' => 'guru_kelas'])->id,
    ]);

    $this->actingAs($this->admin)->post('/admin/tahun-ajaran/salin', [
        'tahun_sumber_id' => $ganjil->id,
        'tahun_tujuan_id' => $baru->id,
    ])->assertSessionHasNoErrors();

    expect(Rombel::where('tahun_ajaran_id', $baru->id)->count())->toBe(1)
        ->and(Jadwal::where('tahun_ajaran_id', $baru->id)->count())->toBe(1);
});

test('halaman salin struktur menampilkan semester pada opsi dan menjelaskan genap memakai struktur sama', function () {
    [$ganjil] = siapkanTahunPlusRombel();
    $genap = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'genap',
        'tanggal_mulai' => '2027-01-01',
        'tanggal_selesai' => '2027-06-30',
    ]);

    $response = $this->actingAs($this->admin)->get('/admin/tahun-ajaran/salin')
        ->assertOk()
        ->assertSee('Tahun ajaran sumber')
        ->assertSee('Semester Genap memakai struktur tahun yang sama')
        ->assertDontSee('value="'.$genap->id.'"', false);

    $html = $response->getContent();
    preg_match('/<select id="tahun_sumber_id".*?<\/select>/s', $html, $sumber);
    preg_match('/<select id="tahun_tujuan_id".*?<\/select>/s', $html, $tujuan);

    expect($sumber[0] ?? '')
        ->toContain('2026/2027 Ganjil (Aktif)')
        ->toContain('2027/2028 Ganjil')
        ->and($tujuan[0] ?? '')
        ->toContain('2026/2027 Ganjil (Aktif)')
        ->toContain('2027/2028 Ganjil');
});

test('salin struktur menolak sumber genap atau tanpa rombel', function () {
    [$ganjil, $baru] = siapkanTahunPlusRombel();
    $genap = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'genap',
        'tanggal_mulai' => '2027-01-01',
        'tanggal_selesai' => '2027-06-30',
    ]);

    $this->actingAs($this->admin)->from('/admin/tahun-ajaran/salin')->post('/admin/tahun-ajaran/salin', [
        'tahun_sumber_id' => $genap->id,
        'tahun_tujuan_id' => $baru->id,
    ])->assertSessionHasErrors('tahun_sumber_id');

    $kosong = TahunAjaran::create([
        'nama' => '2028/2029',
        'semester' => 'ganjil',
        'tanggal_mulai' => '2028-07-01',
        'tanggal_selesai' => '2028-12-31',
    ]);

    $this->actingAs($this->admin)->from('/admin/tahun-ajaran/salin')->post('/admin/tahun-ajaran/salin', [
        'tahun_sumber_id' => $kosong->id,
        'tahun_tujuan_id' => $baru->id,
    ])->assertSessionHasErrors('tahun_sumber_id');
});
