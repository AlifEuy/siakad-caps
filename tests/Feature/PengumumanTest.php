<?php

use App\Models\Pengumuman;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

function buatPengumuman(array $extra = []): Pengumuman
{
    return Pengumuman::create([
        'judul' => 'Judul Info',
        'isi' => 'Isi pengumuman.',
        'target' => Pengumuman::SEMUA,
        ...$extra,
    ]);
}

test('admin bisa CRUD pengumuman', function () {
    $this->actingAs($this->admin)->post('/admin/pengumuman', [
        'judul' => 'Libur Nasional',
        'isi' => 'Sekolah libur.',
        'target' => 'semua',
        'pin' => '1',
    ])->assertSessionHasNoErrors();

    $row = Pengumuman::first();
    expect($row->judul)->toBe('Libur Nasional')->and($row->pin)->toBeTrue();

    $this->actingAs($this->admin)->put("/admin/pengumuman/{$row->id}", [
        'judul' => 'Libur Revisi',
        'isi' => 'Sekolah libur.',
        'target' => 'guru',
    ])->assertSessionHasNoErrors();

    expect($row->refresh()->judul)->toBe('Libur Revisi')->and($row->pin)->toBeFalse();

    $this->actingAs($this->admin)->delete("/admin/pengumuman/{$row->id}")->assertRedirect();

    expect(Pengumuman::count())->toBe(0);
});

test('target dan validasi jadwal tayang', function () {
    $this->actingAs($this->admin)->from('/admin/pengumuman/create')->post('/admin/pengumuman', [
        'judul' => 'X',
        'isi' => 'Y',
        'target' => 'siswa',
    ])->assertSessionHasErrors('target');

    expect(Pengumuman::count())->toBe(0);
});

test('guru membaca sesuai target dan urutan pin', function () {
    buatPengumuman(['judul' => 'Untuk Guru', 'target' => 'guru']);
    buatPengumuman(['judul' => 'Untuk Ortu', 'target' => 'orang_tua']);
    buatPengumuman(['judul' => 'Pin Semua', 'pin' => true, 'tayang_at' => now()->subDay()]);

    $guru = User::factory()->create(['role' => 'guru_mapel']);

    $halaman = $this->actingAs($guru)->get('/guru/pengumuman')->assertOk();

    $halaman->assertSee('Untuk Guru')->assertSee('Pin Semua')->assertDontSee('Untuk Ortu');
    expect(strpos($halaman->getContent(), 'Pin Semua') < strpos($halaman->getContent(), 'Untuk Guru'))->toBeTrue();
});

test('terjadwal belum tayang disembunyikan, di luar target 404', function () {
    $besok = buatPengumuman(['judul' => 'Besok', 'tayang_at' => now()->addDay()]);
    $ortuSaja = buatPengumuman(['judul' => 'Ortu Saja', 'target' => 'orang_tua']);

    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $this->actingAs($guru)->get('/guru/pengumuman')->assertOk()->assertDontSee('Besok');
    $this->actingAs($guru)->get('/guru/pengumuman/'.$besok->id)->assertNotFound();
    $this->actingAs($guru)->get('/guru/pengumuman/'.$ortuSaja->id)->assertNotFound();
});

test('orang tua membaca sesuai target', function () {
    buatPengumuman(['judul' => 'Untuk Ortu', 'target' => 'orang_tua']);
    buatPengumuman(['judul' => 'Untuk Guru', 'target' => 'guru']);

    $ortu = User::factory()->create(['role' => 'orang_tua']);

    $this->actingAs($ortu)->get('/orang-tua/pengumuman')
        ->assertOk()
        ->assertSee('Untuk Ortu')
        ->assertDontSee('Untuk Guru');
});

test('admin bisa membaca isi pengumuman dari dashboard', function () {
    $row = buatPengumuman(['judul' => 'Libur Sekolah', 'isi' => 'Sekolah libur dua hari.']);

    $this->actingAs($this->admin)->get('/admin/pengumuman/'.$row->id)
        ->assertOk()
        ->assertSee('Libur Sekolah')
        ->assertSee('Sekolah libur dua hari.');
});

test('halaman master memakai datatables dan dashboard menampilkan', function () {
    buatPengumuman(['judul' => 'Info Dashboard']);

    $this->actingAs($this->admin)->get('/admin/pengumuman')
        ->assertOk()
        ->assertSee("initTabelData('#tabel-pengumuman'", false);

    $this->actingAs($this->admin)->get('/dashboard')->assertOk()->assertSee('Info Dashboard');

    $guru = User::factory()->create(['role' => 'guru_kelas']);
    $this->actingAs($guru)->get('/dashboard')->assertOk()->assertSee('Info Dashboard');
});
