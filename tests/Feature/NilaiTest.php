<?php

use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tp;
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
    $this->siswa = Siswa::create([
        'nis' => '001',
        'nisn' => '1234567890',
        'nama' => 'Anak Uji',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
        'rombel_id' => $this->rombel->id,
    ]);
    $mapel = Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
    $this->tp = Tp::create([
        'mapel_id' => $mapel->id,
        'fase' => 'B',
        'urutan' => 1,
        'kompetensi' => 'Perkalian',
    ]);
    $this->tp->kktp()->create([
        'ambang' => 70,
        'perlu_bimbingan' => 'Perlu bimbingan intensif',
        'cukup' => 'Cukup dengan bantuan',
        'baik' => 'Baik dan mandiri',
        'sangat_baik' => 'Sangat baik dan teliti',
    ]);
});

function paketNilai(array $extra = []): array
{
    $tp = Tp::first();
    $siswa = Siswa::first();

    return [
        'tp_id' => $tp->id,
        'rombel_id' => Rombel::first()->id,
        'nilai' => [
            $siswa->id => ['formatif' => 65, 'sumatif' => 80, 'deskripsi' => null],
        ],
        ...$extra,
    ];
}

test('nilai tersimpan dan akhir hanya dari sumatif', function () {
    $response = $this->actingAs($this->admin)->post('/admin/nilai', paketNilai());

    $response->assertSessionHasNoErrors();

    $nilai = Nilai::first();

    expect($nilai->formatif)->toBe(65)
        ->and($nilai->akhir())->toBe(80)
        ->and($nilai->tuntas(70))->toBeTrue();
});

test('formatif tidak mengubah nilai akhir', function () {
    $this->actingAs($this->admin)->post('/admin/nilai', paketNilai());
    $this->actingAs($this->admin)->post('/admin/nilai', paketNilai([
        'nilai' => [Siswa::first()->id => ['formatif' => 100, 'sumatif' => 80, 'deskripsi' => null]],
    ]));

    expect(Nilai::first()->akhir())->toBe(80);
});

test('kunci nilai memblokir guru tapi tidak admin', function () {
    TahunAjaran::aktif()->update(['kunci_nilai' => now()->subDay()->toDateString()]);

    $this->actingAs(User::factory()->create(['role' => 'guru_kelas']))
        ->post('/guru/nilai', paketNilai())
        ->assertSessionHasErrors('kunci');

    $this->actingAs($this->admin)->post('/admin/nilai', paketNilai())->assertSessionHasNoErrors();
});

test('deskripsi terisi otomatis dari rubrik', function () {
    $this->actingAs($this->admin)->post('/admin/nilai', paketNilai());

    $this->actingAs($this->admin)->post('/admin/nilai/deskripsi', [
        'tp_id' => Tp::first()->id,
        'rombel_id' => Rombel::first()->id,
    ])->assertSessionHasNoErrors();

    expect(Nilai::first()->deskripsi)->toContain('mandiri');
});

test('isi cepat mengisi sumatif yang kosong', function () {
    Siswa::create([
        'nis' => '002',
        'nisn' => '1234567891',
        'nama' => 'Anak Kedua',
        'jk' => 'P',
        'tanggal_lahir' => '2018-06-01',
        'rombel_id' => Rombel::first()->id,
    ]);

    $this->actingAs($this->admin)->post('/admin/nilai/isi-cepat', [
        'tp_id' => Tp::first()->id,
        'rombel_id' => Rombel::first()->id,
        'sumatif' => 75,
    ])->assertSessionHasNoErrors();

    expect(Nilai::count())->toBe(2)
        ->and(Nilai::where('sumatif', 75)->count())->toBe(2);
});

test('halaman index dan tabel ajax terender', function () {
    $this->actingAs($this->admin)->get('/admin/nilai')
        ->assertOk()
        ->assertSee('Penilaian');

    $this->actingAs($this->admin)->get('/admin/nilai/tabel?mapel_id='.Mapel::first()->id.'&rombel_id='.Rombel::first()->id.'&tp_id='.Tp::first()->id)
        ->assertOk()
        ->assertSee('Anak Uji');

    $this->actingAs($this->admin)->get('/admin/nilai/tabel?tab=leger&mapel_id='.Mapel::first()->id.'&rombel_id='.Rombel::first()->id)
        ->assertOk()
        ->assertSee('TP 1');
});

test('guru bisa menginput, ortu ditolak', function () {
    $guru = User::factory()->create(['role' => 'guru_kelas']);
    $ortu = User::factory()->create(['role' => 'orang_tua']);

    $this->actingAs($guru)->post('/guru/nilai', paketNilai())->assertSessionHasNoErrors();
    $this->actingAs($ortu)->get('/guru/nilai')->assertForbidden();
    $this->actingAs($ortu)->get('/admin/nilai')->assertForbidden();
});

test('opsi TP termuat per mapel tanpa reload', function () {
    $this->actingAs($this->admin)->get('/admin/nilai/tp-options?mapel_id='.Mapel::first()->id)
        ->assertOk()
        ->assertSee('Fase B');
});
