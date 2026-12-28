<?php

use App\Models\Absensi;
use App\Models\CatatanWali;
use App\Models\Ekskul;
use App\Models\Jadwal;
use App\Models\Kenaikan;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\ProjekP5;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tp;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

function siapkanPeriodeAktif(string $peran = 'guru_kelas'): array
{
    $ganjil = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'ganjil', 'tanggal_mulai' => '2026-07-01', 'tanggal_selesai' => '2026-12-31']);
    $genap = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'genap', 'tanggal_mulai' => '2027-01-01', 'tanggal_selesai' => '2027-06-30', 'aktif' => true]);
    $lama = TahunAjaran::create(['nama' => '2025/2026', 'semester' => 'ganjil', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2025-12-31']);
    $depan = TahunAjaran::create(['nama' => '2027/2028', 'semester' => 'ganjil', 'tanggal_mulai' => '2027-07-01', 'tanggal_selesai' => '2027-12-31']);
    $guru = User::factory()->create(['role' => $peran]);
    $wali = $peran === 'guru_kelas' ? $guru : User::factory()->create(['role' => 'guru_kelas']);
    $admin = User::factory()->create(['role' => 'admin']);
    $ortu = User::factory()->create(['role' => 'orang_tua']);
    $mapel = Mapel::create(['kode' => 'BIND', 'nama' => 'Bahasa Indonesia', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
    $rombels = [];
    foreach (['aktif' => $ganjil, 'lama' => $lama, 'depan' => $depan] as $kunci => $tahun) {
        $rombels[$kunci] = Rombel::create(['tahun_ajaran_id' => $tahun->id, 'tingkat' => 4, 'nama' => 'Rombel '.$kunci, 'wali_user_id' => $wali->id]);
        Jadwal::create(['tahun_ajaran_id' => $tahun->id, 'rombel_id' => $rombels[$kunci]->id, 'hari' => 'senin', 'jam_mulai' => '07:00', 'jam_selesai' => '08:00', 'jenis' => 'mapel', 'mapel_id' => $mapel->id, 'pengajar_user_id' => $guru->id]);
    }
    $siswa = Siswa::create(['nis' => 'PER001', 'nama' => 'Anak Periode Aktif', 'jk' => 'P', 'tanggal_lahir' => '2017-01-01', 'rombel_id' => $rombels['aktif']->id, 'ortu_user_id' => $ortu->id]);
    $tp = Tp::create(['mapel_id' => $mapel->id, 'fase' => 'B', 'urutan' => 1, 'kompetensi' => 'Membaca']);
    $tp->kktp()->create(['ambang' => 70, 'perlu_bimbingan' => 'PB', 'cukup' => 'C', 'baik' => 'B', 'sangat_baik' => 'SB']);
    foreach ([[$ganjil, 25], [$genap, 88]] as [$tahun, $nilai]) {
        Nilai::create(['tp_id' => $tp->id, 'siswa_id' => $siswa->id, 'tahun_ajaran_id' => $tahun->id, 'sumatif' => $nilai]);
    }
    foreach ([$ganjil, $genap, $lama, $depan] as $tahun) {
        ProjekP5::create(['tahun_ajaran_id' => $tahun->id, 'tema' => 'kearifan_lokal', 'judul' => 'Projek '.$tahun->label, 'pembina_user_id' => $peran === 'guru_mapel' ? $guru->id : null]);
    }
    Ekskul::create(['nama' => 'Klub Membaca', 'jenis' => 'pilihan', 'pembina_user_id' => $peran === 'guru_mapel' ? $guru->id : null]);

    return compact('ganjil', 'genap', 'lama', 'depan', 'guru', 'admin', 'ortu', 'rombels', 'siswa', 'tp');
}

test('kenaikan admin hanya menampilkan rombel tahun aktif pada semester Genap', function () {
    $f = siapkanPeriodeAktif();

    $this->actingAs($f['admin'])->get('/admin/kenaikan/kelas')
        ->assertOk()->assertSee('2026/2027 Genap (Aktif)')
        ->assertViewHas('rombels', fn ($rombels) => $rombels->modelKeys() === [$f['rombels']['aktif']->id]);
});

test('kenaikan admin kosong jika semester Ganjil atau belum ada periode aktif', function (bool $ganjil) {
    $f = siapkanPeriodeAktif();
    TahunAjaran::where('aktif', true)->update(['aktif' => false]);
    if ($ganjil) {
        TahunAjaran::switchActiveTo($f['ganjil']);
    }

    $this->actingAs($f['admin'])->get('/admin/kenaikan/kelas')
        ->assertOk()->assertViewHas('rombels', fn ($rombels) => $rombels->isEmpty());
})->with(['Ganjil' => true, 'tanpa periode' => false]);

test('sidang admin menolak rombel di luar tahun aktif', function (string $tahun) {
    $f = siapkanPeriodeAktif();

    $this->actingAs($f['admin'])->get('/admin/kenaikan/'.$f['rombels'][$tahun]->id)
        ->assertRedirect('/admin/kenaikan')->assertSessionHasErrors('kenaikan');
})->with(['lama', 'depan']);

test('halaman guru hanya menyediakan rombel tahun aktif meskipun meminta tahun lain', function (string $peran, string $halaman) {
    $f = siapkanPeriodeAktif($peran);

    $this->actingAs($f['guru'])->get('/guru/'.$halaman.'?rombel_id='.$f['rombels']['depan']->id)
        ->assertOk()->assertSee('2026/2027 Genap (Aktif)')
        ->assertViewHas('rombels', fn ($rombels) => $rombels->modelKeys() === [$f['rombels']['aktif']->id]);
})->with([
    'wali jadwal' => ['guru_kelas', 'jadwal'],
    'wali absensi' => ['guru_kelas', 'absensi'],
    'wali nilai' => ['guru_kelas', 'nilai'],
    'wali P5' => ['guru_kelas', 'p5'],
    'wali ekskul' => ['guru_kelas', 'ekskul'],
    'wali rapor' => ['guru_kelas', 'rapor'],
    'mapel nilai' => ['guru_mapel', 'nilai'],
    'mapel P5' => ['guru_mapel', 'p5'],
    'mapel ekskul' => ['guru_mapel', 'ekskul'],
]);

test('dashboard wali memilih rombel aktif meskipun rombel tahun depan lebih baru', function () {
    $f = siapkanPeriodeAktif();

    $this->actingAs($f['guru'])->get('/dashboard')
        ->assertOk()->assertViewHas('rombel', fn (Rombel $rombel) => $rombel->is($f['rombels']['aktif']));
});

test('jadwal dan hitungan dashboard guru mapel tidak mencakup tahun lain', function () {
    $f = siapkanPeriodeAktif('guru_mapel');

    $this->actingAs($f['guru'])->get('/guru/jadwal')
        ->assertOk()->assertSee('Rombel aktif')->assertDontSee('Rombel lama')->assertDontSee('Rombel depan');
    $this->get('/dashboard')->assertOk()->assertViewHas('rombelCount', 1)
        ->assertViewHas('projekDibina', fn ($projek) => $projek->pluck('tahun_ajaran_id')->all() === [$f['genap']->id]);
});

test('guru tidak dapat menulis nilai pada rombel di luar tahun aktif', function (string $tahun) {
    $f = siapkanPeriodeAktif();
    $f['siswa']->update(['rombel_id' => $f['rombels'][$tahun]->id]);

    $this->actingAs($f['guru'])->post('/guru/nilai', ['rombel_id' => $f['rombels'][$tahun]->id, 'tp_id' => $f['tp']->id, 'nilai' => [$f['siswa']->id => ['sumatif' => 99]]])
        ->assertForbidden();

    $this->assertDatabaseMissing('nilai', ['siswa_id' => $f['siswa']->id, 'sumatif' => 99]);
})->with(['lama', 'depan']);

test('guru tidak mendapat rombel saat belum ada tahun aktif', function () {
    $f = siapkanPeriodeAktif();
    TahunAjaran::where('aktif', true)->update(['aktif' => false]);

    $this->actingAs($f['guru'])->get('/guru/nilai')
        ->assertOk()->assertViewHas('rombels', fn ($rombels) => $rombels->isEmpty());
});

test('input nilai guru memperbarui Genap tanpa menimpa Ganjil', function () {
    $f = siapkanPeriodeAktif();

    $this->actingAs($f['guru'])->post('/guru/nilai', ['rombel_id' => $f['rombels']['aktif']->id, 'tp_id' => $f['tp']->id, 'nilai' => [$f['siswa']->id => ['sumatif' => 99]]])
        ->assertRedirect()->assertSessionHasNoErrors();

    $this->assertDatabaseHas('nilai', ['siswa_id' => $f['siswa']->id, 'tahun_ajaran_id' => $f['genap']->id, 'sumatif' => 99]);
    $this->assertDatabaseHas('nilai', ['siswa_id' => $f['siswa']->id, 'tahun_ajaran_id' => $f['ganjil']->id, 'sumatif' => 25]);
});

test('guru tidak dapat mengisi presensi dan catatan pada rombel di luar tahun aktif', function () {
    $f = siapkanPeriodeAktif();
    $f['siswa']->update(['rombel_id' => $f['rombels']['depan']->id]);

    $this->actingAs($f['guru'])->post('/guru/absensi', ['rombel_id' => $f['rombels']['depan']->id, 'tanggal' => '2027-01-04'])
        ->assertForbidden();
    $this->post('/guru/rapor/catatan', ['rombel_id' => $f['rombels']['depan']->id, 'catatan' => [$f['siswa']->id => 'Catatan salah periode']])
        ->assertForbidden();

    $this->assertDatabaseCount('absensi', 0);
    $this->assertDatabaseMissing('catatan_wali', ['teks' => 'Catatan salah periode']);
});

test('guru tidak dapat menilai projek semester yang tidak aktif', function () {
    $f = siapkanPeriodeAktif();
    $projek = ProjekP5::where('tahun_ajaran_id', $f['ganjil']->id)->firstOrFail();

    $this->actingAs($f['guru'])->post('/guru/p5', ['projek_id' => $projek->id, 'rombel_id' => $f['rombels']['aktif']->id, 'nilai' => [$f['siswa']->id => ['predikat' => 'BSH']]])
        ->assertForbidden();

    $this->assertDatabaseMissing('nilai_p5', ['projek_id' => $projek->id, 'siswa_id' => $f['siswa']->id]);
});

test('portal orang tua membaca nilai dan catatan Genap serta membatasi riwayat kehadiran', function () {
    $f = siapkanPeriodeAktif();
    CatatanWali::create(['siswa_id' => $f['siswa']->id, 'tahun_ajaran_id' => $f['genap']->id, 'teks' => 'Catatan Genap terkini']);
    Absensi::create(['rombel_id' => $f['rombels']['aktif']->id, 'siswa_id' => $f['siswa']->id, 'tanggal' => '2026-12-31', 'status' => 'alpa']);
    Absensi::create(['rombel_id' => $f['rombels']['aktif']->id, 'siswa_id' => $f['siswa']->id, 'tanggal' => '2027-01-04', 'status' => 'hadir']);
    $this->travelTo('2027-01-05 08:00:00');

    $this->actingAs($f['ortu'])->get('/orang-tua/nilai')->assertOk()
        ->assertSee('2026/2027 Genap (Aktif)')
        ->assertViewHas('laporan', fn ($laporan) => $laporan['mapel'][0]['nilai'] === 88);
    $this->get('/orang-tua/buku-rapor')->assertOk()->assertSee('Catatan Genap terkini');
    $this->get('/orang-tua/kehadiran')->assertOk()
        ->assertViewHas('riwayat', fn ($riwayat) => $riwayat->pluck('status')->all() === ['hadir']);
    $this->get('/orang-tua')->assertOk()
        ->assertViewHas('trenPresensi', fn ($tren) => array_sum($tren['seri']['alpa']) === 0 && array_sum($tren['seri']['hadir']) === 1);
});

test('portal orang tua tidak menampilkan rombel tahun lain sebagai data berjalan', function (string $tahun) {
    $f = siapkanPeriodeAktif();
    $f['siswa']->update(['rombel_id' => $f['rombels'][$tahun]->id]);

    $this->actingAs($f['ortu'])->get('/orang-tua/nilai')->assertOk()
        ->assertSee('Belum ada rombel anak pada tahun ajaran aktif.');
    $this->get('/orang-tua/buku-rapor')->assertOk()->assertDontSee('Terbaru');
})->with(['lama', 'depan']);

test('keputusan kenaikan tahun lalu tidak masuk rapor tahun berjalan', function () {
    $f = siapkanPeriodeAktif();
    Kenaikan::create(['siswa_id' => $f['siswa']->id, 'tahun_ajaran_id' => $f['lama']->id, 'rombel_asal_id' => $f['rombels']['lama']->id, 'rombel_tujuan_id' => $f['rombels']['aktif']->id, 'keputusan' => 'naik', 'diputuskan_oleh' => $f['admin']->id]);

    $this->actingAs($f['ortu'])->get('/orang-tua/nilai')->assertOk()
        ->assertViewHas('laporan', fn ($laporan) => $laporan['keputusan'] === null);
});

test('filter tahunan admin menampilkan semester aktif pada opsi tahun yang sama', function (string $halaman) {
    $f = siapkanPeriodeAktif();

    $this->actingAs($f['admin'])->get('/admin/'.$halaman)->assertOk()
        ->assertSee('2026/2027 Genap (Aktif)');
})->with(['rombel', 'rombel/create', 'guru', 'siswa', 'jadwal', 'nilai', 'tahun-ajaran/salin', 'ppdb-periode/create']);

test('seeder demo mengaktifkan Genap dan mengisi data semester pada rombel tahunan', function () {
    $this->seed(DatabaseSeeder::class);

    $aktif = TahunAjaran::aktif();
    expect($aktif->semester)->toBe('genap');
    expect(TahunAjaran::where('aktif', true)->count())->toBe(1);
    expect(Rombel::tahunAktif()->count())->toBe(6);
    $this->assertDatabaseHas('nilai', ['tahun_ajaran_id' => $aktif->id]);
    $this->assertDatabaseHas('projek_p5', ['tahun_ajaran_id' => $aktif->id]);
    $this->assertDatabaseHas('nilai_ekskul', ['tahun_ajaran_id' => $aktif->id]);
    $this->assertDatabaseHas('catatan_wali', ['tahun_ajaran_id' => $aktif->id]);
    $this->assertDatabaseMissing('nilai', ['tahun_ajaran_id' => $aktif->identitas()->id]);
    expect(Rombel::where('tahun_ajaran_id', $aktif->id)->count())->toBe(0);
});
