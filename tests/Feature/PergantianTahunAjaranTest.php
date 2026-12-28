<?php

use App\Models\Absensi;
use App\Models\ArsipRapor;
use App\Models\CatatanWali;
use App\Models\Ekskul;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\NilaiEkskul;
use App\Models\NilaiP5;
use App\Models\ProjekP5;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tp;
use App\Models\User;
use Tests\TestCase;

function siapkanTransisiTahun(): array
{
    $ganjil = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'ganjil', 'tanggal_mulai' => '2026-07-01', 'tanggal_selesai' => '2026-12-31']);
    $genap = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'genap', 'tanggal_mulai' => '2027-01-01', 'tanggal_selesai' => '2027-06-30', 'aktif' => true]);
    $baru = TahunAjaran::create(['nama' => '2027/2028', 'semester' => 'ganjil', 'tanggal_mulai' => '2027-07-01', 'tanggal_selesai' => '2027-12-31']);
    $admin = User::factory()->create(['role' => 'admin']);
    $ortu = User::factory()->create(['role' => 'orang_tua']);
    $guruMapel = User::factory()->create(['role' => 'guru_mapel']);
    $mapel = Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
    $wali = $rombel = [];
    foreach ([4, 5, 6] as $tingkat) {
        $wali[$tingkat] = User::factory()->create(['role' => 'guru_kelas']);
        $rombel[$tingkat] = Rombel::create(['tahun_ajaran_id' => $ganjil->id, 'tingkat' => $tingkat, 'nama' => $tingkat.'A', 'wali_user_id' => $wali[$tingkat]->id]);
        Jadwal::create(['tahun_ajaran_id' => $ganjil->id, 'rombel_id' => $rombel[$tingkat]->id, 'hari' => 'senin', 'jam_mulai' => '07:00', 'jam_selesai' => '08:00', 'jenis' => 'mapel', 'mapel_id' => $mapel->id, 'pengajar_user_id' => $guruMapel->id]);
    }
    $tps = [];
    foreach (['B', 'C'] as $fase) {
        $tps[$fase] = Tp::create(['mapel_id' => $mapel->id, 'fase' => $fase, 'urutan' => 1, 'kompetensi' => 'Kompetensi '.$fase]);
        $tps[$fase]->kktp()->create(['ambang' => 70, 'perlu_bimbingan' => 'PB', 'cukup' => 'C', 'baik' => 'B', 'sangat_baik' => 'SB']);
    }
    $projek = ProjekP5::create(['tahun_ajaran_id' => $genap->id, 'tema' => 'kearifan_lokal', 'judul' => 'Projek Tahun Lama']);
    $anak = Siswa::create(['nis' => 'TRANS001', 'nama' => 'Anak Naik Kelas', 'jk' => 'P', 'tanggal_lahir' => '2017-01-01', 'rombel_id' => $rombel[4]->id, 'ortu_user_id' => $ortu->id]);
    $kakak = Siswa::create(['nis' => 'TRANS002', 'nama' => 'Kakak Lulus', 'jk' => 'L', 'tanggal_lahir' => '2015-01-01', 'rombel_id' => $rombel[6]->id, 'ortu_user_id' => $ortu->id]);
    foreach ([[$anak, 'B'], [$kakak, 'C']] as [$siswa, $fase]) {
        Nilai::create(['tp_id' => $tps[$fase]->id, 'siswa_id' => $siswa->id, 'tahun_ajaran_id' => $genap->id, 'sumatif' => 88]);
        NilaiP5::create(['projek_id' => $projek->id, 'siswa_id' => $siswa->id, 'predikat' => 'BSH']);
        NilaiEkskul::create(['ekskul_id' => Ekskul::where('nama', 'Pramuka')->firstOrFail()->id, 'siswa_id' => $siswa->id, 'tahun_ajaran_id' => $genap->id, 'predikat' => 'Baik']);
        CatatanWali::create(['siswa_id' => $siswa->id, 'tahun_ajaran_id' => $genap->id, 'teks' => 'Catatan akhir tahun lama']);
    }

    return compact('ganjil', 'genap', 'baru', 'admin', 'ortu', 'guruMapel', 'mapel', 'wali', 'rombel', 'tps', 'anak', 'kakak');
}

function prosesTransisiTahun(TestCase $test, array $f): Rombel
{
    $test->actingAs($f['admin'])->post('/admin/tahun-ajaran/salin', ['tahun_sumber_id' => $f['ganjil']->id, 'tahun_tujuan_id' => $f['baru']->id])
        ->assertRedirect()->assertSessionHasNoErrors();
    $tujuan = Rombel::where('tahun_ajaran_id', $f['baru']->id)->where('tingkat', 5)->firstOrFail();
    foreach ([4, 6] as $tingkat) {
        $test->actingAs($f['wali'][$tingkat])->post('/guru/rapor/'.$f['rombel'][$tingkat]->id.'/finalisasi')
            ->assertRedirect()->assertSessionHasNoErrors()->assertSessionMissing('kekurangan');
    }
    $test->actingAs($f['admin'])->post('/admin/kenaikan/'.$f['rombel'][4]->id.'/eksekusi', [
        'ikut' => [$f['anak']->id => '1'], 'keputusan' => [$f['anak']->id => 'naik'], 'tujuan' => [$f['anak']->id => $tujuan->id],
    ])->assertRedirect()->assertSessionHasNoErrors();
    $test->post('/admin/kenaikan/'.$f['rombel'][6]->id.'/eksekusi', [
        'ikut' => [$f['kakak']->id => '1'], 'keputusan' => [$f['kakak']->id => 'lulus'],
    ])->assertRedirect()->assertSessionHasNoErrors();

    return $tujuan;
}

test('aktivasi tahun baru ditolak jika masih ada siswa aktif pada tahun yang ditinggalkan', function () {
    $f = siapkanTransisiTahun();

    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['baru']->id.'/aktif')
        ->assertRedirect()->assertSessionHasErrors('tahun');

    $this->assertDatabaseHas('tahun_ajaran', ['id' => $f['genap']->id, 'aktif' => true]);
    $this->assertDatabaseHas('tahun_ajaran', ['id' => $f['baru']->id, 'aktif' => false]);
});

test('mengaktifkan ulang periode berjalan mempertahankan tepat satu periode aktif', function () {
    $f = siapkanTransisiTahun();

    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['genap']->id.'/aktif')
        ->assertRedirect()->assertSessionHasNoErrors();

    $this->assertDatabaseHas('tahun_ajaran', ['id' => $f['genap']->id, 'aktif' => true]);
    expect(TahunAjaran::where('aktif', true)->count())->toBe(1);
});

test('aktivasi memakai kondisi database meskipun model periode masih menyimpan status lama', function () {
    $f = siapkanTransisiTahun();
    TahunAjaran::switchActiveTo($f['baru']);

    TahunAjaran::switchActiveTo($f['genap']);

    $this->assertDatabaseHas('tahun_ajaran', ['id' => $f['genap']->id, 'aktif' => true]);
    $this->assertDatabaseHas('tahun_ajaran', ['id' => $f['baru']->id, 'aktif' => false]);
    expect(TahunAjaran::where('aktif', true)->count())->toBe(1);
});

test('salin struktur berulang tidak menggandakan jadwal tahun baru', function () {
    $f = siapkanTransisiTahun();
    $payload = ['tahun_sumber_id' => $f['ganjil']->id, 'tahun_tujuan_id' => $f['baru']->id];

    $this->actingAs($f['admin'])->post('/admin/tahun-ajaran/salin', $payload)->assertRedirect()->assertSessionHasNoErrors();
    $this->post('/admin/tahun-ajaran/salin', $payload)->assertRedirect()->assertSessionHasNoErrors();

    expect(Rombel::where('tahun_ajaran_id', $f['baru']->id)->count())->toBe(3);
    expect(Jadwal::where('tahun_ajaran_id', $f['baru']->id)->count())->toBe(3);
});

test('salin ulang mempertahankan penugasan dan jadwal yang sudah disesuaikan pada tahun tujuan', function () {
    $f = siapkanTransisiTahun();
    $payload = ['tahun_sumber_id' => $f['ganjil']->id, 'tahun_tujuan_id' => $f['baru']->id];
    $this->actingAs($f['admin'])->post('/admin/tahun-ajaran/salin', $payload)->assertSessionHasNoErrors();
    $rombel = Rombel::where('tahun_ajaran_id', $f['baru']->id)->where('tingkat', 5)->firstOrFail();
    $pengganti = User::factory()->create(['role' => 'guru_kelas']);
    $rombel->update(['wali_user_id' => $pengganti->id]);
    $jadwal = Jadwal::where('rombel_id', $rombel->id)->firstOrFail();
    $jadwal->update(['hari' => 'rabu', 'jam_mulai' => '09:00', 'jam_selesai' => '10:00', 'pengajar_user_id' => $pengganti->id]);

    $this->post('/admin/tahun-ajaran/salin', $payload)->assertRedirect()->assertSessionHasNoErrors();

    $this->assertDatabaseHas('rombel', ['id' => $rombel->id, 'wali_user_id' => $pengganti->id]);
    $this->assertDatabaseHas('jadwal', ['id' => $jadwal->id, 'hari' => 'rabu', 'pengajar_user_id' => $pengganti->id]);
    expect(Jadwal::where('rombel_id', $rombel->id)->count())->toBe(1);
});

test('portal memakai anak aktif tahun baru ketika sesi masih menunjuk anak yang sudah lulus', function () {
    $f = siapkanTransisiTahun();
    prosesTransisiTahun($this, $f);
    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['baru']->id.'/aktif')->assertSessionHasNoErrors();

    $this->actingAs($f['ortu'])->withSession(['anak_id' => $f['kakak']->id])->get('/orang-tua/nilai')
        ->assertOk()->assertViewHas('anak', fn ($anak) => $anak?->is($f['anak']))->assertSessionHas('anak_id', $f['anak']->id);
});

test('portal mengabaikan sesi anak yang sudah tidak tertaut tetapi menolak pilihan eksplisit anak orang lain', function () {
    $f = siapkanTransisiTahun();
    prosesTransisiTahun($this, $f);
    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['baru']->id.'/aktif')->assertSessionHasNoErrors();
    $f['kakak']->update(['ortu_user_id' => null]);

    $this->actingAs($f['ortu'])->withSession(['anak_id' => $f['kakak']->id])->get('/orang-tua/nilai')
        ->assertOk()->assertViewHas('anak', fn ($anak) => $anak?->is($f['anak']));
    $this->get('/orang-tua/nilai?anak_id='.$f['kakak']->id)->assertNotFound();
});

test('pilihan eksplisit anak yang lulus tetap membuka buku arsip setelah tahun baru aktif', function () {
    $f = siapkanTransisiTahun();
    prosesTransisiTahun($this, $f);
    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['baru']->id.'/aktif')->assertSessionHasNoErrors();

    $this->actingAs($f['ortu'])->get('/orang-tua/buku-rapor?anak_id='.$f['kakak']->id)->assertOk()
        ->assertViewHas('anak', fn ($anak) => $anak->is($f['kakak']))->assertViewHas('rombelAktif', false)
        ->assertSee('2026/2027 Genap');
    $this->get('/orang-tua/rapor/'.$f['kakak']->id.'?periode='.$f['genap']->id)->assertOk()->assertSee('Lulus');
});

test('jadwal admin memilih tahun aktif saat struktur masa depan sudah dibuat', function () {
    $f = siapkanTransisiTahun();
    $tujuan = prosesTransisiTahun($this, $f);
    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['baru']->id.'/aktif')->assertSessionHasNoErrors();
    $masaDepan = TahunAjaran::create(['nama' => '2028/2029', 'semester' => 'ganjil', 'tanggal_mulai' => '2028-07-01', 'tanggal_selesai' => '2028-12-31']);
    Rombel::create(['tahun_ajaran_id' => $masaDepan->id, 'tingkat' => 5, 'nama' => '5 Masa Depan', 'wali_user_id' => $f['wali'][5]->id]);

    $this->get('/admin/jadwal')->assertOk()
        ->assertViewHas('rombel', fn ($rombel) => $rombel?->tahun_ajaran_id === $f['baru']->id);
    $this->get('/admin/jadwal?rombel_id='.$tujuan->id)->assertOk()->assertViewHas('rombel', fn ($rombel) => $rombel->is($tujuan));
});

test('ringkasan admin tahun baru tidak menjumlahkan rombel dan presensi tahun lama', function () {
    $f = siapkanTransisiTahun();
    prosesTransisiTahun($this, $f);
    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['baru']->id.'/aktif')->assertSessionHasNoErrors();
    Absensi::create(['siswa_id' => $f['anak']->id, 'rombel_id' => $f['rombel'][4]->id, 'tanggal' => '2027-06-30', 'status' => 'alpa']);
    $this->travelTo('2027-07-05 08:00:00');

    $this->get('/dashboard')->assertOk()->assertViewHas('totalRombel', 3)
        ->assertViewHas('totalSiswa', 1)
        ->assertViewHas('trenPresensi', fn ($tren) => array_sum($tren['seri']['alpa']) === 0);
});

test('pantau P5 memilih semester aktif meskipun projek masa depan lebih baru', function () {
    $f = siapkanTransisiTahun();
    prosesTransisiTahun($this, $f);
    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['baru']->id.'/aktif')->assertSessionHasNoErrors();
    $projek = ProjekP5::create(['tahun_ajaran_id' => $f['baru']->id, 'tema' => 'kearifan_lokal', 'judul' => 'Projek Tahun Baru']);
    $depan = TahunAjaran::create(['nama' => '2028/2029', 'semester' => 'ganjil']);
    ProjekP5::create(['tahun_ajaran_id' => $depan->id, 'tema' => 'kearifan_lokal', 'judul' => 'Projek Tahun Depan']);

    $this->get('/admin/p5-nilai')->assertOk()->assertViewHas('projek', fn ($pilihan) => $pilihan?->is($projek));
});

test('pantau P5 menjelaskan periode baru yang belum memiliki projek dan tetap dapat membuka projek lama', function () {
    $f = siapkanTransisiTahun();
    prosesTransisiTahun($this, $f);
    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['baru']->id.'/aktif')->assertSessionHasNoErrors();
    $projekLama = ProjekP5::where('tahun_ajaran_id', $f['genap']->id)->firstOrFail();

    $this->get('/admin/p5-nilai')->assertOk()->assertViewHas('projek', null)->assertSee('Belum ada projek pada periode aktif');
    $this->get('/admin/p5-nilai?projek_id='.$projekLama->id)->assertOk()
        ->assertViewHas('projek', fn ($projek) => $projek->is($projekLama));
});

test('jadwal menjelaskan tahun aktif yang belum memiliki rombel', function () {
    $f = siapkanTransisiTahun();
    Siswa::query()->update(['status' => 'nonaktif']);
    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['baru']->id.'/aktif')->assertSessionHasNoErrors();

    $this->get('/admin/jadwal')->assertOk()->assertViewHas('rombel', null)->assertSee('Belum ada rombel pada tahun aktif');
});

test('ringkasan guru mapel menghitung TP fase kelas baru tanpa memasukkan fase tahun lalu', function () {
    $f = siapkanTransisiTahun();
    prosesTransisiTahun($this, $f);
    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['baru']->id.'/aktif')->assertSessionHasNoErrors();
    Nilai::create(['tp_id' => $f['tps']['C']->id, 'siswa_id' => $f['anak']->id, 'tahun_ajaran_id' => $f['baru']->id, 'sumatif' => 95]);

    $this->actingAs($f['guruMapel'])->get('/dashboard')->assertOk()
        ->assertViewHas('keterisianMapel', [['label' => 'MTK', 'persen' => 100]]);
});

test('ringkasan nilai tidak menghitung nilai satu rombel sebagai keterisian rombel lain', function (string $peran) {
    $f = siapkanTransisiTahun();
    $tujuan = prosesTransisiTahun($this, $f);
    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['baru']->id.'/aktif')->assertSessionHasNoErrors();
    $rombel6 = Rombel::where('tahun_ajaran_id', $f['baru']->id)->where('tingkat', 6)->firstOrFail();
    Siswa::create(['nis' => 'TRANS003', 'nama' => 'Siswa Kelas Enam Baru', 'jk' => 'P', 'tanggal_lahir' => '2016-01-01', 'rombel_id' => $rombel6->id]);
    $mapel = Mapel::create(['kode' => 'SENI', 'nama' => 'Seni', 'tingkat_dari' => 5, 'tingkat_sampai' => 6]);
    $tp = Tp::create(['mapel_id' => $mapel->id, 'fase' => 'C', 'urutan' => 1, 'kompetensi' => 'Menggambar']);
    foreach ([$tujuan, $rombel6] as $rombel) {
        Jadwal::create(['tahun_ajaran_id' => $f['baru']->id, 'rombel_id' => $rombel->id, 'hari' => 'selasa', 'jam_mulai' => '07:00', 'jam_selesai' => '08:00', 'jenis' => 'mapel', 'mapel_id' => $mapel->id, 'pengajar_user_id' => $f['guruMapel']->id]);
    }
    Nilai::create(['tp_id' => $tp->id, 'siswa_id' => $f['anak']->id, 'tahun_ajaran_id' => $f['baru']->id, 'sumatif' => 95]);

    $this->actingAs($peran === 'admin' ? $f['admin'] : $f['guruMapel'])->get('/dashboard')->assertOk()
        ->assertViewHas('keterisianMapel', fn ($data) => collect($data)->firstWhere('label', 'SENI') === ['label' => 'SENI', 'persen' => 50]);
})->with(['admin', 'guru_mapel']);

test('monitoring absensi tahun baru memakai rombel aktif dan tetap menyediakan ekspor riwayat', function () {
    $f = siapkanTransisiTahun();
    prosesTransisiTahun($this, $f);
    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['baru']->id.'/aktif')->assertSessionHasNoErrors();

    $this->get('/admin/absensi')->assertOk()
        ->assertViewHas('baris', fn ($baris) => $baris->count() === 3 && $baris->every(fn ($row) => $row['rombel']->tahun_ajaran_id === $f['baru']->id))
        ->assertViewHas('rombelsEkspor', fn ($rombels) => $rombels->contains('id', $f['rombel'][4]->id));
});

test('siswa guru dan orang tua mengikuti tahun baru setelah salin finalisasi kenaikan dan aktivasi', function () {
    $f = siapkanTransisiTahun();
    $tujuan = prosesTransisiTahun($this, $f);
    $this->assertDatabaseHas('tahun_ajaran', ['id' => $f['genap']->id, 'aktif' => true]);

    $this->actingAs($f['admin'])->patch('/admin/tahun-ajaran/'.$f['baru']->id.'/aktif')->assertRedirect()->assertSessionHasNoErrors();

    $this->assertDatabaseHas('siswa', ['id' => $f['anak']->id, 'rombel_id' => $tujuan->id, 'ortu_user_id' => $f['ortu']->id, 'status' => 'aktif']);
    $this->assertDatabaseHas('siswa', ['id' => $f['kakak']->id, 'rombel_id' => null, 'status' => 'lulus']);
    $this->assertDatabaseHas('users', ['id' => $f['ortu']->id, 'is_active' => true]);
    $this->get('/admin/siswa?tahun_ajaran_id='.$f['baru']->id)->assertOk()
        ->assertViewHas('siswa', fn ($siswa) => $siswa->modelKeys() === [$f['anak']->id]);
    $this->actingAs($f['wali'][5])->get('/dashboard')->assertOk()
        ->assertViewHas('rombel', fn ($rombel) => $rombel->is($tujuan))->assertViewHas('jumlahSiswa', 1);
    $this->get('/guru/absensi')->assertOk()->assertViewHas('rombel', fn ($rombel) => $rombel->is($tujuan));
    $this->get('/guru/rapor')->assertOk()->assertViewHas('rombels', fn ($rombels) => $rombels->modelKeys() === [$tujuan->id]);
    $this->actingAs($f['guruMapel'])->get('/guru/nilai?rombel_id='.$tujuan->id)->assertOk()
        ->assertViewHas('tps', fn ($tps) => $tps->modelKeys() === [$f['tps']['C']->id])
        ->assertViewHas('baris', fn ($baris) => $baris->count() === 1 && $baris->first()['nilai'] === null);
    $this->post('/guru/nilai', ['rombel_id' => $tujuan->id, 'tp_id' => $f['tps']['C']->id, 'nilai' => [$f['anak']->id => ['sumatif' => 95]]])
        ->assertRedirect()->assertSessionHasNoErrors();
    $this->actingAs($f['ortu'])->get('/orang-tua/nilai?anak_id='.$f['anak']->id)->assertOk()
        ->assertViewHas('laporan', fn ($laporan) => $laporan['tahun']->id === $f['baru']->id && $laporan['mapel'][0]['nilai'] === 95 && $laporan['catatan'] === null && $laporan['keputusan'] === null);
    $this->get('/orang-tua/rapor/'.$f['anak']->id.'?periode='.$f['genap']->id)->assertOk()->assertSee('Catatan akhir tahun lama')->assertSee('Naik ke kelas 5A');
    $this->get('/orang-tua/buku-rapor')->assertOk()->assertViewHas('rombelAktif', true)->assertViewHas('raporTerkunci', false);
    $this->actingAs($f['wali'][4])->get('/guru/rapor/'.$tujuan->id)->assertForbidden();
    $arsip = ArsipRapor::where('siswa_id', $f['anak']->id)->firstOrFail();
    $this->get('/arsip-rapor/'.$arsip->id)->assertOk()->assertSee('Catatan akhir tahun lama');
    $this->assertDatabaseHas('nilai', ['siswa_id' => $f['anak']->id, 'tahun_ajaran_id' => $f['genap']->id, 'sumatif' => 88]);
    expect(Jadwal::where('tahun_ajaran_id', $f['ganjil']->id)->count())->toBe(3);
});
