<?php

use App\Models\ArsipRapor;
use App\Models\FinalisasiRapor;
use App\Models\Jadwal;
use App\Models\Kenaikan;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\NilaiP5;
use App\Models\ProjekP5;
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
    $genap = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'genap',
        'tanggal_mulai' => '2027-01-01',
        'tanggal_selesai' => '2027-06-30',
        'aktif' => false,
    ]);
    $tahunBerikut = TahunAjaran::create([
        'nama' => '2027/2028',
        'semester' => 'ganjil',
        'tanggal_mulai' => '2027-07-01',
        'tanggal_selesai' => '2027-12-31',
        'aktif' => false,
    ]);
    TahunAjaran::switchActiveTo($genap);
    $this->wali = User::factory()->create(['role' => 'guru_kelas']);
    $waliAtas = User::factory()->create(['role' => 'guru_kelas']);
    $this->rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => $this->wali->id,
    ]);
    $this->tujuan = Rombel::create([
        'tahun_ajaran_id' => $tahunBerikut->id,
        'tingkat' => 5,
        'nama' => '5A',
        'wali_user_id' => $waliAtas->id,
    ]);
    $this->siswa = Siswa::create([
        'nis' => '001',
        'nisn' => '1234567890',
        'nama' => 'Anak Uji',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
        'rombel_id' => $this->rombel->id,
    ]);
    $mtk = Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
    Jadwal::create([
        'tahun_ajaran_id' => $tahun->id,
        'rombel_id' => $this->rombel->id,
        'hari' => 'senin',
        'jam_mulai' => '07:00',
        'jam_selesai' => '07:35',
        'jenis' => 'mapel',
        'mapel_id' => $mtk->id,
        'pengajar_user_id' => $this->wali->id,
    ]);
    foreach ([1, 2, 3, 4] as $urutan) {
        $tp = Tp::create(['mapel_id' => $mtk->id, 'fase' => 'B', 'urutan' => $urutan, 'kompetensi' => "TP {$urutan}"]);
        $tp->kktp()->create([
            'ambang' => 70,
            'perlu_bimbingan' => 'PB',
            'cukup' => 'C',
            'baik' => 'B',
            'sangat_baik' => 'SB',
        ]);
    }
    $this->projek = ProjekP5::create([
        'tahun_ajaran_id' => $genap->id,
        'tema' => 'kearifan_lokal',
        'judul' => 'Pasar Kreasi',
        'pembina_user_id' => $this->wali->id,
    ]);
});

function nilaiSemua(int $sumatif, ?string $predikat = 'BSH'): void
{
    $tahunId = TahunAjaran::aktif()->id;

    foreach (Tp::all() as $tp) {
        Nilai::create(['tp_id' => $tp->id, 'siswa_id' => Siswa::first()->id, 'tahun_ajaran_id' => $tahunId, 'sumatif' => $sumatif]);
    }

    if ($predikat) {
        NilaiP5::create(['projek_id' => ProjekP5::first()->id, 'siswa_id' => Siswa::first()->id, 'predikat' => $predikat]);
    }
}

function finalisasiSidang(): void
{
    $rombel = Rombel::where('nama', '4A')->first();

    FinalisasiRapor::create([
        'rombel_id' => $rombel->id,
        'tahun_ajaran_id' => $rombel->tahunAjaran->efektif()->id,
        'finalized_at' => now(),
        'finalized_by' => User::where('role', 'admin')->first()->id,
    ]);
}

function paketEksekusi(array $extra = []): array
{
    $siswaId = Siswa::first()->id;

    return [
        'tujuan' => [$siswaId => Rombel::where('nama', '5A')->first()->id],
        'ikut' => [$siswaId => '1'],
        'keputusan' => [$siswaId => 'naik'],
        'catatan' => [$siswaId => 'Layak naik.'],
        ...$extra,
    ];
}

test('rekomendasi hijau untuk tuntas semua', function () {
    nilaiSemua(80);

    $this->actingAs($this->admin)->get('/admin/kenaikan/'.$this->rombel->id)
        ->assertOk()
        ->assertSee('bg-green-100 text-green-800">Naik</span>', false)
        ->assertSee('Naik kelas');
});

test('rekomendasi kuning untuk 1-3 TP tak tuntas', function () {
    nilaiSemua(80);
    Nilai::first()->update(['sumatif' => 50]);

    $this->actingAs($this->admin)->get('/admin/kenaikan/'.$this->rombel->id)
        ->assertOk()
        ->assertSee('bg-yellow-100 text-yellow-800">Pertimbangan</span>', false);
});

test('rekomendasi merah untuk banyak TP tak tuntas atau P5 MB', function () {
    nilaiSemua(50, 'MB');

    $this->actingAs($this->admin)->get('/admin/kenaikan/'.$this->rombel->id)
        ->assertOk()
        ->assertSee('bg-error-container text-on-error-container">Tinggal</span>', false);
});

test('eksekusi diblokir bila rapor belum final', function () {
    nilaiSemua(80);

    $this->actingAs($this->admin)->from('/admin/kenaikan/'.$this->rombel->id)
        ->post('/admin/kenaikan/'.$this->rombel->id.'/eksekusi', paketEksekusi())
        ->assertSessionHasErrors('finalisasi');

    expect(Kenaikan::count())->toBe(0);
});

test('eksekusi memindahkan yang naik dan mencatat TP tertinggal', function () {
    nilaiSemua(80);
    Nilai::first()->update(['sumatif' => 50]);
    finalisasiSidang();

    $this->actingAs($this->admin)->post('/admin/kenaikan/'.$this->rombel->id.'/eksekusi', paketEksekusi())
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $siswa = Siswa::first();
    $putusan = Kenaikan::first();

    expect($putusan->keputusan)->toBe('naik')
        ->and($siswa->rombel_id)->toBe(Rombel::where('nama', '5A')->first()->id)
        ->and($putusan->tp_snapshot)->toHaveCount(1);
});

test('kasus merah wajib catatan musyawarah', function () {
    nilaiSemua(50, 'MB');
    finalisasiSidang();

    $this->actingAs($this->admin)->from('/admin/kenaikan/'.$this->rombel->id)
        ->post('/admin/kenaikan/'.$this->rombel->id.'/eksekusi', paketEksekusi(['catatan' => []]))
        ->assertSessionHasErrors('catatan.'.Siswa::first()->id);

    expect(Kenaikan::count())->toBe(0);
});

test('kelulusan kelas 6 melepas rombel', function () {
    $rombel = $this->rombel;
    $rombel->update(['tingkat' => 6]);
    nilaiSemua(80);
    finalisasiSidang();

    $this->actingAs($this->admin)->post('/admin/kenaikan/'.$rombel->id.'/eksekusi', paketEksekusi())
        ->assertSessionHasNoErrors();

    $siswa = Siswa::first();

    expect(Kenaikan::first()->keputusan)->toBe('lulus')
        ->and($siswa->status)->toBe('lulus')
        ->and($siswa->rombel_id)->toBeNull();
});

test('keputusan pindah keluar ditolak sidang', function () {
    nilaiSemua(80);
    finalisasiSidang();

    $this->actingAs($this->admin)->from('/admin/kenaikan/'.$this->rombel->id)->post('/admin/kenaikan/'.$this->rombel->id.'/eksekusi', paketEksekusi([
        'keputusan' => [Siswa::first()->id => 'pindah'],
    ]))->assertSessionHasErrors('keputusan.'.Siswa::first()->id);

    expect(Kenaikan::count())->toBe(0);
});

test('keputusan tampil pada arsip rapor asal tanpa masuk rapor tahun baru', function () {
    nilaiSemua(80);
    finalisasiSidang();

    $this->actingAs($this->admin)->post('/admin/kenaikan/'.$this->rombel->id.'/eksekusi', paketEksekusi());

    $siswaBaru = Siswa::first();

    $this->actingAs($this->admin)->get('/admin/rapor/'.Rombel::where('nama', '5A')->first()->id.'/siswa/'.$siswaBaru->id)
        ->assertOk()
        ->assertViewHas('laporan', fn (array $laporan) => $laporan['keputusan'] === null);

    $arsip = ArsipRapor::where('siswa_id', $siswaBaru->id)->firstOrFail();
    $this->get('/arsip-rapor/'.$arsip->id)->assertOk()->assertSee('Naik ke kelas 5A');
});

test('matriks peran sidang', function () {
    $this->actingAs($this->wali)->get('/guru/kenaikan')->assertRedirect(route('guru.kenaikan.sidang', $this->rombel));
    $this->actingAs($this->wali)->get('/guru/kenaikan/'.$this->rombel->id)
        ->assertOk()
        ->assertDontSee('Eksekusi Kenaikan');

    $mapel = User::factory()->create(['role' => 'guru_mapel']);
    $ortu = User::factory()->create(['role' => 'orang_tua']);

    $this->actingAs($mapel)->get('/guru/kenaikan')->assertForbidden();
    $this->actingAs($ortu)->get('/guru/kenaikan')->assertForbidden();
    $this->actingAs($ortu)->get('/admin/kenaikan')->assertForbidden();
});

test('halaman sidang guru hanya menampilkan kolom ringkas', function () {
    $this->actingAs($this->wali)->get('/guru/kenaikan/'.$this->rombel->id)
        ->assertOk()
        ->assertSee('Rekomendasi')
        ->assertDontSee('Rata-rata')
        ->assertDontSee('Alpa')
        ->assertDontSee('Keputusan')
        ->assertDontSee('Rombel Tujuan');
});

test('hub kenaikan menampilkan dua jalur', function () {
    $this->actingAs($this->admin)->get('/admin/kenaikan')
        ->assertOk()
        ->assertSee('Naik Kelas')
        ->assertSee('Naik Semester');
});

test('setelah genap aktif rombel dan jadwal tahun berjalan tetap bisa dikelola', function () {
    $genapId = TahunAjaran::genap()->firstOrFail()->id;

    $this->actingAs($this->admin)->get('/admin/rombel')
        ->assertOk()
        ->assertSee('4A')
        ->assertDontSee('5A');

    $html = $this->actingAs($this->admin)->get('/admin/jadwal/create?rombel_id='.$this->rombel->id)
        ->assertOk()
        ->getContent();

    preg_match('/<select id="tahun_ajaran_id"[^>]*>(.*?)<\/select>/s', $html, $select);
    expect($select[1] ?? '')->toContain('value="'.$this->rombel->tahun_ajaran_id.'"')
        ->not->toContain('value="'.$genapId.'"');
});

test('hub kenaikan menampilkan rombel belum final dan petunjuk finalisasi guru kelas', function () {
    TahunAjaran::where('aktif', true)->update(['aktif' => false]);
    TahunAjaran::where('semester', 'ganjil')->where('nama', '2026/2027')->update(['aktif' => true]);

    $this->actingAs($this->admin)->get('/admin/kenaikan')
        ->assertOk()
        ->assertSee('1 rombel belum final')
        ->assertSee('4A')
        ->assertSee('Guru Kelas')
        ->assertSee('Lengkap belum berarti final');

    FinalisasiRapor::create([
        'rombel_id' => $this->rombel->id,
        'tahun_ajaran_id' => $this->rombel->tahun_ajaran_id,
        'finalized_at' => now(),
        'finalized_by' => $this->admin->id,
    ]);

    $this->actingAs($this->admin)->get('/admin/kenaikan')
        ->assertOk()
        ->assertSee('Semua rombel sudah final');
});

test('naik semester diblokir bila belum final atau genap absen', function () {
    TahunAjaran::where('aktif', true)->update(['aktif' => false]);
    TahunAjaran::where('semester', 'ganjil')->where('nama', '2026/2027')->update(['aktif' => true]);

    $response = $this->actingAs($this->admin)->from('/admin/kenaikan')->post('/admin/kenaikan/naik-semester')
        ->assertSessionHasErrors('semester');

    expect(session('errors')->first('semester'))
        ->toContain('4A')
        ->toContain('Guru Kelas')
        ->and(TahunAjaran::aktif()->semester)->toBe('ganjil');
});

test('naik semester mengaktifkan genap', function () {
    TahunAjaran::where('aktif', true)->update(['aktif' => false]);
    TahunAjaran::where('semester', 'ganjil')->where('nama', '2026/2027')->update(['aktif' => true]);

    $genap = TahunAjaran::firstOrCreate(
        ['nama' => '2026/2027', 'semester' => 'genap'],
        ['tanggal_mulai' => '2027-01-01', 'tanggal_selesai' => '2027-06-30']
    );
    FinalisasiRapor::create([
        'rombel_id' => $this->rombel->id,
        'tahun_ajaran_id' => $this->rombel->tahun_ajaran_id,
        'finalized_at' => now(),
        'finalized_by' => $this->admin->id,
    ]);
    FinalisasiRapor::create([
        'rombel_id' => $this->tujuan->id,
        'tahun_ajaran_id' => $this->tujuan->tahun_ajaran_id,
        'finalized_at' => now(),
        'finalized_by' => $this->admin->id,
    ]);

    $this->actingAs($this->admin)->post('/admin/kenaikan/naik-semester')->assertSessionHasNoErrors();

    expect(TahunAjaran::aktif()->id)->toBe($genap->id);
});
