<?php

use App\Models\Pendaftar;
use App\Models\PpdbPeriode;
use App\Models\TahunAjaran;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $tahun = TahunAjaran::create(['nama' => '2026/2027', 'aktif' => true]);
    $this->periode = PpdbPeriode::create([
        'tahun_ajaran_id' => $tahun->id,
        'nama' => 'Gelombang 1',
        'tanggal_mulai' => now()->subDay()->toDateString(),
        'tanggal_selesai' => now()->addMonth()->toDateString(),
        'kuota' => 140,
        'kuota_zonasi' => 2,
        'kuota_afirmasi' => 21,
        'kuota_pindah' => 7,
        'usia_minimal_tahun' => 6,
    ]);
});

function buatPendaftar(PpdbPeriode $periode, string $status, int $urut = 1): Pendaftar
{
    return Pendaftar::create([
        'periode_id' => $periode->id,
        'jalur' => 'zonasi',
        'nama' => "Anak {$urut}",
        'nik' => str_pad((string) $urut, 16, '0', STR_PAD_LEFT),
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '2019-05-12',
        'jk' => 'L',
        'agama' => 'Islam',
        'alamat' => 'Jl. Uji',
        'status' => $status,
    ]);
}

test('promosi cadangan menjadi lolos saat kuota tersisa', function () {
    buatPendaftar($this->periode, Pendaftar::STATUS_LOLOS, 1);
    $cadangan = buatPendaftar($this->periode, Pendaftar::STATUS_CADANGAN, 2);

    $this->actingAs($this->admin)->get("/admin/ppdb-pendaftar/{$cadangan->id}")
        ->assertOk()
        ->assertSee('Promosikan ke Lolos');

    $this->actingAs($this->admin)->post("/admin/ppdb-pendaftar/{$cadangan->id}/promosi")
        ->assertSessionHasNoErrors();

    expect($cadangan->refresh()->status)->toBe(Pendaftar::STATUS_LOLOS);
});

test('promosi ditolak saat kuota jalur penuh', function () {
    buatPendaftar($this->periode, Pendaftar::STATUS_LOLOS, 1);
    buatPendaftar($this->periode, Pendaftar::STATUS_LOLOS, 2);
    $cadangan = buatPendaftar($this->periode, Pendaftar::STATUS_CADANGAN, 3);

    $this->actingAs($this->admin)->post("/admin/ppdb-pendaftar/{$cadangan->id}/promosi")
        ->assertSessionHasErrors('status');

    expect($cadangan->refresh()->status)->toBe(Pendaftar::STATUS_CADANGAN);
});

test('yang sudah daftar ulang ikut menghabiskan kuota jalur', function () {
    buatPendaftar($this->periode, Pendaftar::STATUS_DAFTAR_ULANG, 1);
    buatPendaftar($this->periode, Pendaftar::STATUS_LOLOS, 2);
    $cadangan = buatPendaftar($this->periode, Pendaftar::STATUS_CADANGAN, 3);

    $this->actingAs($this->admin)->post("/admin/ppdb-pendaftar/{$cadangan->id}/promosi")
        ->assertSessionHasErrors('status');

    expect($cadangan->refresh()->status)->toBe(Pendaftar::STATUS_CADANGAN);
});

test('promosi ditolak untuk status bukan cadangan dan tombol disembunyikan', function () {
    $terverifikasi = buatPendaftar($this->periode, Pendaftar::STATUS_TERVERIFIKASI, 1);

    $this->actingAs($this->admin)->post("/admin/ppdb-pendaftar/{$terverifikasi->id}/promosi")
        ->assertSessionHasErrors('status');

    $lolos = buatPendaftar($this->periode, Pendaftar::STATUS_LOLOS, 2);

    $this->actingAs($this->admin)->get("/admin/ppdb-pendaftar/{$lolos->id}")
        ->assertOk()
        ->assertDontSee('Promosikan ke Lolos');
});

test('tutup manual menutup pendaftaran publik dan bisa dibuka kembali', function () {
    expect($this->periode->dibuka())->toBeTrue();

    $this->actingAs($this->admin)->post("/admin/ppdb-periode/{$this->periode->id}/tutup")
        ->assertSessionHasNoErrors();

    expect($this->periode->refresh()->dibuka())->toBeFalse();

    $this->get('/ppdb/daftar')->assertOk()->assertSee('ditutup');

    $this->actingAs($this->admin)->post("/admin/ppdb-periode/{$this->periode->id}/buka")
        ->assertSessionHasNoErrors();

    expect($this->periode->refresh()->dibuka())->toBeTrue();

    $this->get('/ppdb/daftar')->assertOk()->assertSee('Data Anak');
});

test('tutup dan buka yang tidak valid ditolak', function () {
    $this->periode->update([
        'tanggal_mulai' => now()->subMonths(3)->toDateString(),
        'tanggal_selesai' => now()->subMonths(2)->toDateString(),
    ]);

    $this->actingAs($this->admin)->post("/admin/ppdb-periode/{$this->periode->id}/tutup")
        ->assertSessionHasErrors('periode');

    $this->actingAs($this->admin)->post("/admin/ppdb-periode/{$this->periode->id}/buka")
        ->assertSessionHasErrors('periode');
});

test('umumkan ulang setelah promosi tidak melebihi kuota jalur', function () {
    buatPendaftar($this->periode, Pendaftar::STATUS_TERVERIFIKASI, 1);
    buatPendaftar($this->periode, Pendaftar::STATUS_TERVERIFIKASI, 2);
    $cadangan = buatPendaftar($this->periode, Pendaftar::STATUS_CADANGAN, 3);

    $this->actingAs($this->admin)->post("/admin/ppdb-periode/{$this->periode->id}/pengumuman")
        ->assertSessionHasNoErrors();

    // Kuota zonasi 2 terisi penuh oleh pengumuman pertama.
    $this->actingAs($this->admin)->post("/admin/ppdb-pendaftar/{$cadangan->id}/promosi")
        ->assertSessionHasErrors('status');

    // Satu lolos mengundurkan diri (kembali ke terverifikasi), promosi berhasil.
    Pendaftar::where('periode_id', $this->periode->id)
        ->where('status', Pendaftar::STATUS_LOLOS)
        ->first()
        ->update(['status' => Pendaftar::STATUS_TERVERIFIKASI]);

    $this->actingAs($this->admin)->post("/admin/ppdb-pendaftar/{$cadangan->id}/promosi")
        ->assertSessionHasNoErrors();

    // Umumkan ulang tidak boleh menambah lolos melebihi kuota 2.
    $this->actingAs($this->admin)->post("/admin/ppdb-periode/{$this->periode->id}/pengumuman")
        ->assertSessionHasNoErrors();

    expect(
        Pendaftar::where('periode_id', $this->periode->id)
            ->whereIn('status', [Pendaftar::STATUS_LOLOS, Pendaftar::STATUS_DAFTAR_ULANG])
            ->count()
    )->toBeLessThanOrEqual(2);
});
