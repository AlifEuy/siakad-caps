<?php

use App\Models\Absensi;
use App\Models\Ekskul;
use App\Models\FinalisasiRapor;
use App\Models\Jadwal;
use App\Models\Mapel;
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
    $this->wali = User::factory()->create(['role' => 'guru_kelas']);
    $this->ortu = User::factory()->create(['role' => 'orang_tua']);
    $this->rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => $this->wali->id,
    ]);
    $this->siswa = Siswa::create([
        'nis' => '001',
        'nisn' => '1234567890',
        'nama' => 'Anak Uji',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
        'rombel_id' => $this->rombel->id,
        'ortu_user_id' => $this->ortu->id,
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
    $tp = Tp::create(['mapel_id' => $mtk->id, 'fase' => 'B', 'urutan' => 1, 'kompetensi' => 'Perkalian']);
    $tp->kktp()->create([
        'ambang' => 70,
        'perlu_bimbingan' => 'Perlu bimbingan intensif',
        'cukup' => 'Cukup dengan bantuan',
        'baik' => 'Baik dan mandiri',
        'sangat_baik' => 'Sangat baik dan teliti',
    ]);
    $this->projek = ProjekP5::create([
        'tahun_ajaran_id' => $tahun->id,
        'tema' => 'kearifan_lokal',
        'judul' => 'Pasar Kreasi',
        'pembina_user_id' => $this->wali->id,
    ]);
});

function lengkapiRapor(): void
{
    $wali = User::where('id', Rombel::where('nama', '4A')->first()->wali_user_id)->first();
    $siswaId = Siswa::where('nis', '001')->first()->id;
    $rombelId = Rombel::where('nama', '4A')->first()->id;
    $tpId = Tp::first()->id;
    $projekId = ProjekP5::first()->id;
    $pramukaId = Ekskul::where('nama', 'Pramuka')->first()->id;

    test()->actingAs($wali)->post('/guru/nilai', [
        'tp_id' => $tpId,
        'rombel_id' => $rombelId,
        'nilai' => [$siswaId => ['formatif' => 70, 'sumatif' => 80, 'deskripsi' => null]],
    ])->assertSessionHasNoErrors();

    test()->actingAs($wali)->post('/guru/p5', [
        'projek_id' => $projekId,
        'rombel_id' => $rombelId,
        'nilai' => [$siswaId => ['predikat' => 'BSH', 'deskripsi' => 'Aktif bergotong-royong']],
    ])->assertSessionHasNoErrors();

    test()->actingAs($wali)->post('/guru/ekskul', [
        'ekskul_id' => $pramukaId,
        'rombel_id' => $rombelId,
        'nilai' => [$siswaId => ['predikat' => 'Baik', 'deskripsi' => 'Rajin latihan']],
    ])->assertSessionHasNoErrors();

    test()->actingAs($wali)->post('/guru/catatan', [
        'rombel_id' => $rombelId,
        'catatan' => [$siswaId => 'Anak yang rajin dan sopan.'],
    ])->assertSessionHasNoErrors();

    Absensi::create([
        'rombel_id' => $rombelId,
        'siswa_id' => $siswaId,
        'tanggal' => '2026-08-04',
        'status' => 'sakit',
    ]);
}

test('wali melihat progres dan kekurangan dengan tautan isi langsung', function () {
    $this->actingAs($this->wali)->get('/guru/rapor')
        ->assertOk()
        ->assertSee('4A');

    $this->actingAs($this->wali)->get('/guru/rapor/'.$this->rombel->id)
        ->assertOk()
        ->assertSee('Kurang')
        ->assertSee('Isi langsung');
});

test('finalisasi diblokir bila komponen wajib kosong', function () {
    $this->actingAs($this->wali)->post('/guru/rapor/'.$this->rombel->id.'/finalisasi')
        ->assertSessionHas('kekurangan');

    expect(FinalisasiRapor::count())->toBe(0);
});

test('finalisasi berhasil setelah lengkap dan mengunci input', function () {
    lengkapiRapor();

    $this->actingAs($this->wali)->post('/guru/rapor/'.$this->rombel->id.'/finalisasi')
        ->assertSessionHasNoErrors();

    expect(FinalisasiRapor::count())->toBe(1);

    $this->actingAs($this->wali)->post('/guru/nilai', [
        'tp_id' => Tp::first()->id,
        'rombel_id' => $this->rombel->id,
        'nilai' => [$this->siswa->id => ['formatif' => 70, 'sumatif' => 90, 'deskripsi' => null]],
    ])->assertSessionHasErrors('kunci');
});

test('admin bisa membuka kunci sehingga input jalan lagi', function () {
    lengkapiRapor();

    $this->actingAs($this->wali)->post('/guru/rapor/'.$this->rombel->id.'/finalisasi');
    $this->actingAs($this->admin)->post('/admin/rapor/'.$this->rombel->id.'/buka')->assertRedirect();

    expect(FinalisasiRapor::count())->toBe(0);

    $this->actingAs($this->wali)->post('/guru/nilai', [
        'tp_id' => Tp::first()->id,
        'rombel_id' => $this->rombel->id,
        'nilai' => [$this->siswa->id => ['formatif' => 70, 'sumatif' => 90, 'deskripsi' => null]],
    ])->assertSessionHasNoErrors();
});

test('pratinjau memuat seluruh komponen normatif', function () {
    lengkapiRapor();

    $this->actingAs($this->wali)->get('/guru/rapor/'.$this->rombel->id.'/siswa/'.$this->siswa->id)
        ->assertOk()
        ->assertSee('Matematika')
        ->assertSee('Pramuka')
        ->assertSee('Anak yang rajin dan sopan.');

    $this->actingAs($this->wali)->get('/guru/rapor/'.$this->rombel->id.'/siswa/'.$this->siswa->id.'/p5')
        ->assertOk()
        ->assertSee('Pasar Kreasi')
        ->assertSee('BSH');
});

test('unduh PDF A4 F4 satuan kolektif dan P5', function () {
    lengkapiRapor();

    $unduh = '/guru/rapor/'.$this->rombel->id.'/siswa/'.$this->siswa->id.'/unduh';
    $unduhP5 = '/guru/rapor/'.$this->rombel->id.'/siswa/'.$this->siswa->id.'/unduh-p5';

    foreach ([$unduh.'?kertas=A4', $unduh.'?kertas=F4', $unduhP5.'?kertas=A4', '/guru/rapor/'.$this->rombel->id.'/unduh?kertas=A4'] as $url) {
        $this->actingAs($this->wali)->get($url)
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    $this->actingAs($this->wali)->get($unduh.'?kertas=F5')->assertSessionHasErrors('kertas');
});

test('matriks peran rapor', function () {
    $mapel = User::factory()->create(['role' => 'guru_mapel']);

    $this->actingAs($mapel)->get('/guru/rapor')->assertForbidden();
    $this->actingAs($mapel)->get('/guru/rapor/'.$this->rombel->id)->assertForbidden();
    $this->actingAs($this->ortu)->get('/guru/rapor')->assertForbidden();
    $this->actingAs($this->ortu)->get('/admin/rapor')->assertForbidden();
});

test('orang tua mengunduh rapor anaknya sendiri', function () {
    lengkapiRapor();

    $milik = '/orang-tua/rapor/'.$this->siswa->id.'/unduh?kertas=A4';
    $milikP5 = '/orang-tua/rapor/'.$this->siswa->id.'/unduh-p5?kertas=A4';

    $this->actingAs($this->ortu)->get('/orang-tua/rapor')
        ->assertOk()
        ->assertSee('Anak Uji');

    $this->actingAs($this->ortu)->get($milik)->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->actingAs($this->ortu)->get($milikP5)->assertOk()->assertHeader('content-type', 'application/pdf');

    $anakLain = Siswa::create([
        'nis' => '002',
        'nisn' => '1234567891',
        'nama' => 'Anak Lain',
        'jk' => 'P',
        'tanggal_lahir' => '2018-06-01',
        'rombel_id' => $this->rombel->id,
    ]);

    $this->actingAs($this->ortu)->get('/orang-tua/rapor/'.$anakLain->id.'/unduh')->assertForbidden();
});
