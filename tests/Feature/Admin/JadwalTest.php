<?php

use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $tahun = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'ganjil',
        'tanggal_mulai' => '2026-07-01',
        'tanggal_selesai' => '2026-12-31',
        'aktif' => true,
    ]);
    $wali = User::factory()->create(['role' => 'guru_kelas']);
    $this->rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => $wali->id,
    ]);
    $this->mapel = Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
    $this->pengajar = User::factory()->create(['role' => 'guru_mapel']);
});

function paketJadwal(array $extra = []): array
{
    return [
        'tahun_ajaran_id' => TahunAjaran::aktif()->id,
        'rombel_id' => Rombel::first()->id,
        'hari' => 'senin',
        'jam_mulai' => '07:00',
        'jam_selesai' => '07:35',
        'jenis' => 'mapel',
        'mapel_id' => Mapel::first()->id,
        'pengajar_user_id' => User::where('role', 'guru_mapel')->first()->id,
        ...$extra,
    ];
}

test('admin bisa menambah jadwal', function () {
    $response = $this->actingAs($this->admin)->post('/admin/jadwal', paketJadwal());

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/jadwal?rombel_id='.Rombel::first()->id);
    expect(Jadwal::count())->toBe(1);
});

test('jadwal bertabrakan di rombel yang sama ditolak', function () {
    $this->actingAs($this->admin)->post('/admin/jadwal', paketJadwal());

    $this->actingAs($this->admin)->from('/admin/jadwal/create')->post('/admin/jadwal', paketJadwal([
        'jam_mulai' => '07:10',
        'jam_selesai' => '07:45',
    ]))->assertSessionHasErrors('jam_mulai');

    expect(Jadwal::count())->toBe(1);
});

test('admin bisa mengubah dan menghapus jadwal', function () {
    $this->actingAs($this->admin)->post('/admin/jadwal', paketJadwal());
    $jadwal = Jadwal::first();

    $this->actingAs($this->admin)->put("/admin/jadwal/{$jadwal->id}", paketJadwal([
        'jam_mulai' => '08:00',
        'jam_selesai' => '08:35',
    ]))->assertSessionHasNoErrors();

    expect($jadwal->refresh()->jam_mulai)->toStartWith('08:00');

    $this->actingAs($this->admin)->delete("/admin/jadwal/{$jadwal->id}")->assertRedirect();

    expect(Jadwal::count())->toBe(0);
});

test('halaman jadwal admin memuat tombol kelola', function () {
    $this->actingAs($this->admin)->get('/admin/jadwal?rombel_id='.Rombel::first()->id)
        ->assertOk()
        ->assertSee('Tambah Jadwal');
});

test('guru tidak bisa mengelola jadwal', function () {
    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $this->actingAs($guru)->post('/admin/jadwal', paketJadwal())->assertForbidden();
});
