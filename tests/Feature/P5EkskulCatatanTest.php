<?php

use App\Models\CatatanWali;
use App\Models\Ekskul;
use App\Models\NilaiEkskul;
use App\Models\NilaiP5;
use App\Models\ProjekP5;
use App\Models\Rombel;
use App\Models\Siswa;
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
    $this->wali = User::factory()->create(['role' => 'guru_kelas']);
    $wali2 = User::factory()->create(['role' => 'guru_kelas']);
    $this->pembina = User::factory()->create(['role' => 'guru_mapel']);
    $this->rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => $this->wali->id,
    ]);
    $this->rombelB = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4B',
        'wali_user_id' => $wali2->id,
    ]);
    $this->siswa = Siswa::create([
        'nis' => '001',
        'nisn' => '1234567890',
        'nama' => 'Anak Uji',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
        'rombel_id' => $this->rombel->id,
    ]);
    $this->projek = ProjekP5::create([
        'tahun_ajaran_id' => $tahun->id,
        'tema' => 'kearifan_lokal',
        'judul' => 'Pasar Kreasi',
        'pembina_user_id' => $this->pembina->id,
    ]);
    $this->projekWali = ProjekP5::create([
        'tahun_ajaran_id' => $tahun->id,
        'tema' => 'kebhinekaan',
        'judul' => 'Projek Tanpa Pembina',
    ]);
    $this->pramuka = Ekskul::where('nama', 'Pramuka')->first();
    $this->pramuka->update(['pembina_user_id' => $this->pembina->id]);
    $this->seni = Ekskul::create(['nama' => 'Seni', 'jenis' => Ekskul::PILIHAN]);
});

function paketP5(): array
{
    return [
        'projek_id' => ProjekP5::where('judul', 'Projek Tanpa Pembina')->first()->id,
        'rombel_id' => Rombel::where('nama', '4A')->first()->id,
        'nilai' => [
            Siswa::first()->id => ['predikat' => 'BSH', 'deskripsi' => 'Aktif bergotong-royong'],
        ],
    ];
}

function paketEkskul(): array
{
    return [
        'ekskul_id' => Ekskul::where('nama', 'Seni')->first()->id,
        'rombel_id' => Rombel::where('nama', '4A')->first()->id,
        'nilai' => [
            Siswa::first()->id => ['predikat' => 'Baik', 'deskripsi' => 'Rajin latihan'],
        ],
    ];
}

test('pramuka tersedia default sebagai ekskul wajib', function () {
    expect($this->pramuka->jenis)->toBe(Ekskul::WAJIB);
});

test('admin bisa CRUD projek P5', function () {
    $this->actingAs($this->admin)->post('/admin/p5', [
        'tahun_ajaran_id' => TahunAjaran::aktif()->id,
        'tema' => 'kewirausahaan',
        'judul' => 'Market Day',
        'pembina_user_id' => $this->pembina->id,
    ])->assertSessionHasNoErrors();

    $projek = ProjekP5::where('judul', 'Market Day')->first();
    expect($projek)->not->toBeNull();

    $this->actingAs($this->admin)->put("/admin/p5/{$projek->id}", [
        'tahun_ajaran_id' => TahunAjaran::aktif()->id,
        'tema' => 'kewirausahaan',
        'judul' => 'Market Day Revisi',
        'pembina_user_id' => $this->pembina->id,
    ])->assertSessionHasNoErrors();

    expect($projek->refresh()->judul)->toBe('Market Day Revisi');

    $this->actingAs($this->admin)->delete("/admin/p5/{$projek->id}")->assertRedirect();

    expect(ProjekP5::where('judul', 'Market Day Revisi')->exists())->toBeFalse();
});

test('admin bisa CRUD ekskul', function () {
    $this->actingAs($this->admin)->post('/admin/ekskul', [
        'nama' => 'Futsal',
        'jenis' => Ekskul::PILIHAN,
    ])->assertSessionHasNoErrors();

    $ekskul = Ekskul::where('nama', 'Futsal')->first();
    expect($ekskul)->not->toBeNull();

    $this->actingAs($this->admin)->delete("/admin/ekskul/{$ekskul->id}")->assertRedirect();

    expect(Ekskul::where('nama', 'Futsal')->exists())->toBeFalse();
});

test('wali dan pembina bisa menilai P5', function () {
    $this->actingAs($this->wali)->post('/guru/p5', paketP5())->assertSessionHasNoErrors();

    expect(NilaiP5::first()->predikat)->toBe('BSH');

    $this->actingAs($this->pembina)->post('/guru/p5', [
        'projek_id' => ProjekP5::where('judul', 'Pasar Kreasi')->first()->id,
        'rombel_id' => Rombel::where('nama', '4B')->first()->id,
        'nilai' => [],
    ])->assertSessionHasNoErrors();
});

test('tabel nilai p5 guru bisa dimuat saat ganti projek', function () {
    $projek = ProjekP5::where('judul', 'Projek Tanpa Pembina')->first();

    $this->actingAs($this->wali)
        ->get('/guru/p5/tabel?projek_id='.$projek->id.'&rombel_id='.$this->rombel->id)
        ->assertOk()
        ->assertSee('Simpan Nilai P5')
        ->assertSee(route('guru.p5.store'), false);
});

test('tabel nilai ekskul guru bisa dimuat saat ganti kegiatan', function () {
    $this->actingAs($this->wali)
        ->get('/guru/ekskul/tabel?ekskul_id='.$this->seni->id.'&rombel_id='.$this->rombel->id)
        ->assertOk()
        ->assertSee('Simpan Nilai Ekskul')
        ->assertSee(route('guru.ekskul.store'), false);
});

test('guru luar tidak bisa menilai P5 rombel lain', function () {
    $asing = User::factory()->create(['role' => 'guru_mapel']);

    $this->actingAs($asing)->post('/guru/p5', paketP5())->assertForbidden();

    // Wali 4B tidak bisa menilai 4A.
    $waliB = User::where('id', Rombel::where('nama', '4B')->first()->wali_user_id)->first();
    $this->actingAs($waliB)->post('/guru/p5', paketP5())->assertForbidden();

    expect(NilaiP5::count())->toBe(0);
});

test('predikat P5 di luar skala ditolak', function () {
    $this->actingAs($this->wali)->from('/guru/p5')->post('/guru/p5', [
        ...paketP5(),
        'nilai' => [Siswa::first()->id => ['predikat' => 'A', 'deskripsi' => null]],
    ])->assertSessionHasErrors('nilai.'.Siswa::first()->id.'.predikat');

    expect(NilaiP5::count())->toBe(0);
});

test('pembina dan wali bisa menilai ekskul', function () {
    $this->actingAs($this->wali)->post('/guru/ekskul', paketEkskul())->assertSessionHasNoErrors();

    expect(NilaiEkskul::first()->predikat)->toBe('Baik');

    $this->actingAs($this->pembina)->post('/guru/ekskul', [
        'ekskul_id' => Ekskul::where('nama', 'Pramuka')->first()->id,
        'rombel_id' => Rombel::where('nama', '4B')->first()->id,
        'nilai' => [],
    ])->assertSessionHasNoErrors();
});

test('guru luar tidak bisa menilai ekskul', function () {
    $asing = User::factory()->create(['role' => 'guru_mapel']);

    $this->actingAs($asing)->post('/guru/ekskul', paketEkskul())->assertForbidden();

    expect(NilaiEkskul::count())->toBe(0);
});

test('wali menulis catatan, badge tampil, guru mapel ditolak', function () {
    $this->actingAs($this->wali)->post('/guru/rapor/catatan', [
        'rombel_id' => Rombel::where('nama', '4A')->first()->id,
        'catatan' => [Siswa::first()->id => 'Anak yang rajin dan sopan.'],
    ])->assertSessionHasNoErrors();

    expect(CatatanWali::first()->teks)->toBe('Anak yang rajin dan sopan.');

    $this->actingAs($this->wali)->get('/guru/rapor/'.Rombel::where('nama', '4A')->first()->id)
        ->assertOk()
        ->assertSee('Sudah')
        ->assertSee('Anak yang rajin dan sopan.');

    $this->actingAs($this->pembina)->post('/guru/rapor/catatan', [
        'rombel_id' => Rombel::where('nama', '4A')->first()->id,
        'catatan' => [],
    ])->assertForbidden();
});

test('kunci nilai memblokir input P5 guru', function () {
    TahunAjaran::aktif()->update(['kunci_nilai' => now()->subDay()->toDateString()]);

    $this->actingAs($this->wali)->post('/guru/p5', paketP5())->assertSessionHasErrors('kunci');

    expect(NilaiP5::count())->toBe(0);
});

test('admin bisa memantau tanpa menginput', function () {
    $this->actingAs($this->wali)->post('/guru/p5', paketP5());
    $this->actingAs($this->wali)->post('/guru/ekskul', paketEkskul());
    $this->actingAs($this->wali)->post('/guru/rapor/catatan', [
        'rombel_id' => Rombel::where('nama', '4A')->first()->id,
        'catatan' => [Siswa::first()->id => 'Anak yang rajin dan sopan.'],
    ]);

    $this->actingAs($this->admin)->get('/admin/p5-nilai?projek_id='.ProjekP5::where('judul', 'Projek Tanpa Pembina')->first()->id.'&rombel_id='.Rombel::where('nama', '4A')->first()->id)
        ->assertOk()
        ->assertSee('BSH');
    $this->actingAs($this->admin)->get('/admin/ekskul-nilai?ekskul_id='.Ekskul::where('nama', 'Seni')->first()->id.'&rombel_id='.Rombel::where('nama', '4A')->first()->id)
        ->assertOk()
        ->assertSee('Rajin latihan');
    $this->actingAs($this->admin)->get('/admin/rapor/'.Rombel::where('nama', '4A')->first()->id)
        ->assertOk()
        ->assertSee('Sudah');

    $this->actingAs($this->admin)->post('/guru/p5', paketP5())->assertForbidden();
});

test('halaman master memakai datatables', function () {
    $this->actingAs($this->admin)->get('/admin/p5')
        ->assertOk()
        ->assertSee("initTabelData('#tabel-p5'", false);

    $this->actingAs($this->admin)->get('/admin/ekskul')
        ->assertOk()
        ->assertSee("initTabelData('#tabel-ekskul'", false);
});

test('orang tua ditolak di semua halaman P5', function () {
    $ortu = User::factory()->create(['role' => 'orang_tua']);

    $this->actingAs($ortu)->get('/guru/p5')->assertForbidden();
    $this->actingAs($ortu)->get('/guru/ekskul')->assertForbidden();
    $this->actingAs($ortu)->get('/guru/rapor')->assertForbidden();
    $this->actingAs($ortu)->get('/admin/p5')->assertForbidden();
});
