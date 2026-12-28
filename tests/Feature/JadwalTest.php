<?php

use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Pengaturan;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->tahun = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'ganjil',
        'tanggal_mulai' => '2026-07-01',
        'tanggal_selesai' => '2026-12-31',
        'aktif' => true,
    ]);
    $this->wali = User::factory()->create(['role' => 'guru_kelas']);
    $this->rombel = Rombel::create([
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => $this->wali->id,
    ]);
    $this->mtk = Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
});

function slotJadwal(array $extra = []): array
{
    return [
        'tahun_ajaran_id' => TahunAjaran::first()->id,
        'rombel_id' => Rombel::where('nama', '4A')->first()->id,
        'hari' => 'senin',
        'jam_mulai' => '07:00',
        'jam_selesai' => '08:00',
        'jenis' => 'mapel',
        'mapel_id' => Mapel::where('kode', 'MTK')->first()->id,
        'pengajar_user_id' => User::where('role', 'guru_kelas')->first()->id,
        ...$extra,
    ];
}

test('admin bisa menyusun kegiatan custom bebas', function () {
    $response = $this->actingAs($this->admin)->post('/admin/jadwal', slotJadwal([
        'jam_mulai' => '06:30',
        'jam_selesai' => '07:00',
        'jenis' => 'custom',
        'mapel_id' => null,
        'kegiatan' => 'Upacara',
        'pengajar_user_id' => null,
    ]));

    $response->assertSessionHasNoErrors();

    $jadwal = Jadwal::where('jenis', 'custom')->first();

    expect($jadwal)->not->toBeNull()
        ->and($jadwal->kegiatan)->toBe('Upacara')
        ->and($jadwal->mapel_id)->toBeNull()
        ->and($jadwal->label())->toBe('Upacara');
});

test('custom wajib bernama dan mapel dibuang', function () {
    $response = $this->actingAs($this->admin)->from('/admin/jadwal')->post('/admin/jadwal', slotJadwal([
        'jam_mulai' => '06:30',
        'jam_selesai' => '07:00',
        'jenis' => 'custom',
        'mapel_id' => null,
        'kegiatan' => null,
        'pengajar_user_id' => null,
    ]));

    $response->assertSessionHasErrors('kegiatan');

    $this->actingAs($this->admin)->post('/admin/jadwal', slotJadwal([
        'jam_mulai' => '06:30',
        'jam_selesai' => '07:00',
        'jenis' => 'custom',
        'mapel_id' => Mapel::where('kode', 'MTK')->first()->id,
        'kegiatan' => 'Ngaji',
        'pengajar_user_id' => null,
    ]))->assertSessionHasNoErrors();

    expect(Jadwal::where('jenis', 'custom')->first()->mapel_id)->toBeNull();
});

test('istirahat tanpa mapel dan pengajar bisa disimpan', function () {
    $response = $this->actingAs($this->admin)->post('/admin/jadwal', slotJadwal([
        'jam_mulai' => '09:00',
        'jam_selesai' => '09:15',
        'jenis' => 'istirahat',
        'mapel_id' => null,
        'pengajar_user_id' => null,
    ]));

    $response->assertSessionHasNoErrors();
    expect(Jadwal::where('jenis', 'istirahat')->exists())->toBeTrue();
});

test('mapel wajib diisi untuk jenis mapel', function () {
    $response = $this->actingAs($this->admin)->from('/admin/jadwal')->post('/admin/jadwal', slotJadwal([
        'mapel_id' => null,
    ]));

    $response->assertSessionHasErrors('mapel_id');
});

test('rentang tumpang tindih dalam satu rombel ditolak', function () {
    Jadwal::create(slotJadwal());

    $response = $this->actingAs($this->admin)->from('/admin/jadwal')->post('/admin/jadwal', slotJadwal([
        'jam_mulai' => '07:30',
        'jam_selesai' => '08:30',
    ]));

    $response->assertSessionHasErrors('jam_mulai');

    $boleh = $this->actingAs($this->admin)->post('/admin/jadwal', slotJadwal([
        'jam_mulai' => '08:00',
        'jam_selesai' => '09:00',
    ]));

    $boleh->assertSessionHasNoErrors();
});

test('guru tidak bisa mengajar dua rombel di waktu yang sama', function () {
    $wali2 = User::factory()->create(['role' => 'guru_kelas']);
    $rombel2 = Rombel::create([
        'tahun_ajaran_id' => $this->tahun->id,
        'tingkat' => 4,
        'nama' => '4B',
        'wali_user_id' => $wali2->id,
    ]);
    Jadwal::create(slotJadwal());

    $response = $this->actingAs($this->admin)->from('/admin/jadwal')->post('/admin/jadwal', slotJadwal([
        'rombel_id' => $rombel2->id,
        'jam_mulai' => '07:30',
        'jam_selesai' => '08:30',
    ]));

    $response->assertSessionHasErrors('pengajar_user_id');
});

test('jadwal di hari libur ditolak', function () {
    Pengaturan::current()->update(['hari_libur' => 'sabtu']);

    $response = $this->actingAs($this->admin)->from('/admin/jadwal')->post('/admin/jadwal', slotJadwal(['hari' => 'sabtu']));

    $response->assertSessionHasErrors('hari');
});

test('mapel yang salah tingkat ditolak', function () {
    $ipas = Mapel::create(['kode' => 'IPAS', 'nama' => 'IPAS', 'tingkat_dari' => 3, 'tingkat_sampai' => 6]);
    $tahun1 = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'genap']);
    $rombel1 = Rombel::create([
        'tahun_ajaran_id' => $tahun1->id,
        'tingkat' => 1,
        'nama' => '1A',
        'wali_user_id' => $this->wali->id,
    ]);

    $response = $this->actingAs($this->admin)->from('/admin/jadwal')->post('/admin/jadwal', slotJadwal([
        'rombel_id' => $rombel1->id,
        'mapel_id' => $ipas->id,
    ]));

    $response->assertSessionHasErrors('mapel_id');
});

test('semester genap aktif: jadwal baru tetap memakai tahun identitas ganjil', function () {
    $genap = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'genap',
        'tanggal_mulai' => '2027-01-01',
        'tanggal_selesai' => '2027-06-30',
    ]);
    TahunAjaran::switchActiveTo($genap);

    $html = $this->actingAs($this->admin)->get('/admin/jadwal/create?rombel_id='.$this->rombel->id)
        ->assertOk()
        ->getContent();

    preg_match('/<select id="tahun_ajaran_id"[^>]*>(.*?)<\/select>/s', $html, $select);
    expect($select[1] ?? '')->toContain('value="'.$this->tahun->id.'"')
        ->not->toContain('value="'.$genap->id.'"');

    $this->actingAs($this->admin)->post('/admin/jadwal', slotJadwal())
        ->assertSessionHasNoErrors();

    expect(Jadwal::first()->tahun_ajaran_id)->toBe($this->tahun->id);

    $this->actingAs($this->admin)->from('/admin/jadwal/create')->post('/admin/jadwal', slotJadwal([
        'tahun_ajaran_id' => $genap->id,
        'jam_mulai' => '08:00',
        'jam_selesai' => '09:00',
    ]))->assertSessionHasErrors('tahun_ajaran_id');

    expect(Jadwal::count())->toBe(1);
});

test('guru kelas read-only: bisa lihat, tidak bisa ubah', function () {
    $this->actingAs($this->wali)->get('/guru/jadwal')->assertOk();
    $this->actingAs($this->wali)->post('/admin/jadwal', slotJadwal())->assertForbidden();
});

test('guru mapel read-only dan ortu ditolak', function () {
    $mapel = User::factory()->create(['role' => 'guru_mapel']);
    $ortu = User::factory()->create(['role' => 'orang_tua']);

    $this->actingAs($mapel)->get('/guru/jadwal')->assertOk();
    $this->actingAs($mapel)->post('/admin/jadwal', slotJadwal())->assertForbidden();
    $this->actingAs($ortu)->get('/guru/jadwal')->assertForbidden();
});

test('pengajar wajib hanya untuk jenis mapel', function () {
    $this->actingAs($this->admin)->from('/admin/jadwal')->post('/admin/jadwal', slotJadwal([
        'pengajar_user_id' => null,
    ]))->assertSessionHasErrors('pengajar_user_id');
});

test('form jadwal memuat filter tingkat dan input custom', function () {
    $html = $this->actingAs($this->admin)->get('/admin/jadwal/create')->getContent();

    expect($html)->toContain('data-tingkat')
        ->toContain('bungkus_kegiatan')
        ->toContain('Custom')
        ->not->toContain('value="ngaji"')
        ->not->toContain('value="upacara"');
});
