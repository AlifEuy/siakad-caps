<?php

use App\Models\Absensi;
use App\Models\ArsipRapor;
use App\Models\CatatanWali;
use App\Models\Ekskul;
use App\Models\FinalisasiRapor;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\NilaiEkskul;
use App\Models\NilaiP5;
use App\Models\Pengaturan;
use App\Models\ProjekP5;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tp;
use App\Models\User;
use App\Queries\KesiapanRapor;
use App\Queries\RaporData;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

function siapkanAkademikRegresi(): array
{
    $ganjil = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'ganjil', 'tanggal_mulai' => '2026-07-01', 'tanggal_selesai' => '2026-12-31']);
    $genap = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'genap', 'tanggal_mulai' => '2027-01-01', 'tanggal_selesai' => '2027-06-30', 'aktif' => true]);
    $baru = TahunAjaran::create(['nama' => '2027/2028', 'semester' => 'ganjil', 'tanggal_mulai' => '2027-07-01', 'tanggal_selesai' => '2027-12-31']);
    $admin = User::factory()->create(['role' => 'admin']);
    $wali = User::factory()->create(['role' => 'guru_kelas']);
    $ortu = User::factory()->create(['role' => 'orang_tua']);
    $rombel = Rombel::create(['tahun_ajaran_id' => $ganjil->id, 'tingkat' => 4, 'nama' => '4A', 'wali_user_id' => $wali->id]);
    $tujuan = Rombel::create(['tahun_ajaran_id' => $baru->id, 'tingkat' => 5, 'nama' => '5A', 'wali_user_id' => $wali->id]);
    $siswa = Siswa::create(['nis' => 'REG001', 'nama' => 'Siswa Regresi', 'jk' => 'L', 'tanggal_lahir' => '2017-01-01', 'rombel_id' => $rombel->id, 'ortu_user_id' => $ortu->id]);
    $mapel = Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
    Jadwal::create(['tahun_ajaran_id' => $ganjil->id, 'rombel_id' => $rombel->id, 'hari' => 'senin', 'jam_mulai' => '07:00', 'jam_selesai' => '08:00', 'jenis' => 'mapel', 'mapel_id' => $mapel->id, 'pengajar_user_id' => $wali->id]);
    $tp = Tp::create(['mapel_id' => $mapel->id, 'fase' => 'B', 'urutan' => 1, 'kompetensi' => 'Kompetensi fase B']);
    $tp->kktp()->create(['ambang' => 70, 'perlu_bimbingan' => 'PB', 'cukup' => 'C', 'baik' => 'B', 'sangat_baik' => 'SB']);
    Nilai::create(['tp_id' => $tp->id, 'siswa_id' => $siswa->id, 'tahun_ajaran_id' => $genap->id, 'sumatif' => 80]);
    $projek = ProjekP5::create(['tahun_ajaran_id' => $genap->id, 'tema' => 'kearifan_lokal', 'judul' => 'Projek Regresi']);
    NilaiP5::create(['projek_id' => $projek->id, 'siswa_id' => $siswa->id, 'predikat' => 'BSH']);
    NilaiEkskul::create(['ekskul_id' => Ekskul::where('nama', 'Pramuka')->first()->id, 'siswa_id' => $siswa->id, 'tahun_ajaran_id' => $genap->id, 'predikat' => 'Baik']);
    CatatanWali::create(['siswa_id' => $siswa->id, 'tahun_ajaran_id' => $genap->id, 'teks' => 'Catatan semester Genap']);
    Absensi::create(['rombel_id' => $rombel->id, 'siswa_id' => $siswa->id, 'tanggal' => '2027-02-01', 'status' => 'hadir']);

    return compact('ganjil', 'genap', 'baru', 'admin', 'wali', 'ortu', 'rombel', 'tujuan', 'siswa', 'mapel', 'tp');
}

test('akun yang dinonaktifkan kehilangan sesi pada seluruh area terautentikasi', function (string $path) {
    $user = User::factory()->create(['role' => 'guru_kelas']);
    $this->post('/login', ['login' => $user->username, 'password' => 'password'])->assertRedirect('/dashboard');
    $user->update(['is_active' => false]);
    Auth::forgetGuards();

    $this->get($path)->assertRedirect('/login');

    $this->assertGuest();
})->with(['/guru/jadwal', '/dashboard', '/profile']);

test('kenaikan rombel pertama tidak menghalangi pemrosesan rombel kedua', function () {
    $f = siapkanAkademikRegresi();
    $wali2 = User::factory()->create(['role' => 'guru_kelas']);
    $kedua = Rombel::create(['tahun_ajaran_id' => $f['ganjil']->id, 'tingkat' => 4, 'nama' => '4B', 'wali_user_id' => $wali2->id]);
    $anak2 = Siswa::create(['nis' => 'REG002', 'nama' => 'Siswa Kedua', 'jk' => 'P', 'tanggal_lahir' => '2017-01-01', 'rombel_id' => $kedua->id]);
    foreach ([$f['rombel'], $kedua] as $rombel) {
        FinalisasiRapor::create(['rombel_id' => $rombel->id, 'tahun_ajaran_id' => $f['genap']->id, 'finalized_at' => now(), 'finalized_by' => $f['admin']->id]);
    }

    foreach ([[$f['rombel'], $f['siswa']], [$kedua, $anak2]] as [$rombel, $siswa]) {
        $this->actingAs($f['admin'])->post('/admin/kenaikan/'.$rombel->id.'/eksekusi', ['ikut' => [$siswa->id => '1'], 'tujuan' => [$siswa->id => $f['tujuan']->id], 'keputusan' => [$siswa->id => 'naik']])
            ->assertRedirect()->assertSessionHasNoErrors();
    }

    $this->assertDatabaseHas('siswa', ['id' => $f['siswa']->id, 'rombel_id' => $f['tujuan']->id]);
    $this->assertDatabaseHas('siswa', ['id' => $anak2->id, 'rombel_id' => $f['tujuan']->id]);
    $this->assertDatabaseHas('tahun_ajaran', ['id' => $f['genap']->id, 'aktif' => true]);
});

test('rapor kelas empat hanya menghitung nilai fase B', function () {
    $f = siapkanAkademikRegresi();
    foreach (['A' => 20, 'C' => 50] as $fase => $nilai) {
        $tp = Tp::create(['mapel_id' => $f['mapel']->id, 'fase' => $fase, 'urutan' => 1, 'kompetensi' => 'Kompetensi fase '.$fase]);
        Nilai::create(['tp_id' => $tp->id, 'siswa_id' => $f['siswa']->id, 'tahun_ajaran_id' => $f['genap']->id, 'sumatif' => $nilai]);
    }

    $laporan = app(RaporData::class)->untuk($f['siswa']);

    expect($laporan['mapel'][0]['nilai'])->toBe(80);
});

test('guru tidak dapat menyimpan nilai TP dari fase lain', function () {
    $f = siapkanAkademikRegresi();
    $salah = Tp::create(['mapel_id' => $f['mapel']->id, 'fase' => 'A', 'urutan' => 1, 'kompetensi' => 'Fase A tidak untuk kelas empat']);

    $this->actingAs($f['wali'])->post('/guru/nilai', ['tp_id' => $salah->id, 'rombel_id' => $f['rombel']->id, 'nilai' => [$f['siswa']->id => ['sumatif' => 99]]])
        ->assertRedirect()->assertSessionHasErrors('tp_id');

    $this->assertDatabaseMissing('nilai', ['tp_id' => $salah->id, 'siswa_id' => $f['siswa']->id]);
});

test('kesiapan rapor Genap menerima absensi Genap', function () {
    $f = siapkanAkademikRegresi();

    $siap = app(KesiapanRapor::class)->untukRombel($f['rombel'], 'guru');

    expect($siap['umum'])->toBeEmpty();
    expect($siap['siap'])->toBe(1);
});

test('kesiapan rapor Genap tidak memblokir tanpa presensi dan tidak menghitung presensi Ganjil', function () {
    $f = siapkanAkademikRegresi();
    Absensi::where('siswa_id', $f['siswa']->id)->update(['tanggal' => '2026-08-01']);

    $siap = app(KesiapanRapor::class)->untukRombel($f['rombel'], 'guru');
    $presensi = app(RaporData::class)->untuk($f['siswa'])['presensi'];

    expect($siap['umum'])->toBeEmpty()
        ->and($presensi)->toBe(['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0]);
});

test('rapor final tetap dapat dibaca dan diunduh setelah siswa naik kelas', function () {
    $f = siapkanAkademikRegresi();
    $this->actingAs($f['wali'])->post('/guru/rapor/'.$f['rombel']->id.'/finalisasi')->assertRedirect()->assertSessionHasNoErrors();
    $this->actingAs($f['admin'])->post('/admin/kenaikan/'.$f['rombel']->id.'/eksekusi', ['ikut' => [$f['siswa']->id => '1'], 'tujuan' => [$f['siswa']->id => $f['tujuan']->id], 'keputusan' => [$f['siswa']->id => 'naik']])->assertRedirect()->assertSessionHasNoErrors();
    TahunAjaran::switchActiveTo($f['baru']);

    $this->actingAs($f['ortu'])->get('/orang-tua/rapor/'.$f['siswa']->id.'?periode='.$f['genap']->id)
        ->assertOk()->assertSee('4A')->assertSee('Catatan semester Genap')->assertSee('Naik ke kelas 5A');
    $this->get('/orang-tua/rapor/'.$f['siswa']->id.'/unduh?kertas=F4&periode='.$f['genap']->id)
        ->assertOk()->assertHeader('content-type', 'application/pdf');
});

test('rapor final mempertahankan nilai dan nama sekolah saat data master berubah', function () {
    $f = siapkanAkademikRegresi();
    Pengaturan::current()->update(['nama_sekolah' => 'Sekolah Saat Final']);
    $this->actingAs($f['wali'])->post('/guru/rapor/'.$f['rombel']->id.'/finalisasi')->assertRedirect()->assertSessionHasNoErrors();
    Nilai::where('siswa_id', $f['siswa']->id)->update(['sumatif' => 15]);
    CatatanWali::where('siswa_id', $f['siswa']->id)->update(['teks' => 'Catatan diubah setelah final']);
    Pengaturan::current()->update(['nama_sekolah' => 'Sekolah Diubah']);

    $this->actingAs($f['ortu'])->get('/orang-tua/rapor/'.$f['siswa']->id)
        ->assertOk()->assertSee('Catatan semester Genap')->assertDontSee('Catatan diubah setelah final')
        ->assertViewHas('laporan', fn (array $laporan) => $laporan['mapel'][0]['nilai'] === 80 && $laporan['pengesahan']['sekolah']->nama_sekolah === 'Sekolah Saat Final');
});

test('arsip rapor dibatasi ke admin guru kelas terkait dan orang tua pemilik', function (string $role, ?string $pemilik) {
    $f = siapkanAkademikRegresi();
    $this->actingAs($f['wali'])->post('/guru/rapor/'.$f['rombel']->id.'/finalisasi')->assertRedirect()->assertSessionHasNoErrors();
    $arsip = ArsipRapor::where('siswa_id', $f['siswa']->id)->firstOrFail();
    $user = $pemilik ? $f[$pemilik] : User::factory()->create(['role' => $role]);

    $response = $this->actingAs($user)->get('/arsip-rapor/'.$arsip->id);

    if ($pemilik) {
        $response->assertOk()->assertSee('Catatan semester Genap');
    } else {
        $response->assertForbidden();
    }
})->with([
    'admin' => ['admin', 'admin'], 'guru terkait' => ['guru_kelas', 'wali'], 'orang tua pemilik' => ['orang_tua', 'ortu'],
    'guru kelas lain' => ['guru_kelas', null], 'guru mapel' => ['guru_mapel', null], 'orang tua lain' => ['orang_tua', null],
]);

test('buku rapor menyediakan tautan arsip untuk setiap semester', function () {
    $f = siapkanAkademikRegresi();
    $this->actingAs($f['wali'])->post('/guru/rapor/'.$f['rombel']->id.'/finalisasi')->assertRedirect()->assertSessionHasNoErrors();
    $arsip = ArsipRapor::where('siswa_id', $f['siswa']->id)->firstOrFail();
    $f['siswa']->update(['rombel_id' => $f['tujuan']->id]);
    TahunAjaran::switchActiveTo($f['baru']);

    $this->actingAs($f['ortu'])->get('/orang-tua/buku-rapor?anak_id='.$f['siswa']->id)
        ->assertOk()->assertSee('/arsip-rapor/'.$arsip->id, false)->assertSee('2026/2027 Genap');
});

test('opsi TP mengikuti fase tingkat rombel pada halaman guru dan admin', function (int $tingkat, string $fase) {
    $f = siapkanAkademikRegresi();
    $f['rombel']->update(['tingkat' => $tingkat]);
    foreach (['A', 'C'] as $faseLain) {
        Tp::create(['mapel_id' => $f['mapel']->id, 'fase' => $faseLain, 'urutan' => 1, 'kompetensi' => 'Kompetensi fase '.$faseLain]);
    }

    foreach (['guru' => $f['wali'], 'admin' => $f['admin']] as $area => $user) {
        $this->actingAs($user)->get('/'.$area.'/nilai/tp-options?mapel_id='.$f['mapel']->id.'&rombel_id='.$f['rombel']->id)
            ->assertOk()->assertViewHas('tps', fn ($tps) => $tps->pluck('fase')->all() === [$fase]);
    }
})->with(['kelas 1' => [1, 'A'], 'kelas 2' => [2, 'A'], 'kelas 3' => [3, 'B'], 'kelas 4' => [4, 'B'], 'kelas 5' => [5, 'C'], 'kelas 6' => [6, 'C']]);

test('snapshot semester Ganjil tetap terpisah dari Genap', function () {
    $f = siapkanAkademikRegresi();
    FinalisasiRapor::create(['rombel_id' => $f['rombel']->id, 'tahun_ajaran_id' => $f['ganjil']->id, 'finalized_at' => now(), 'finalized_by' => $f['admin']->id]);
    Nilai::create(['tp_id' => $f['tp']->id, 'siswa_id' => $f['siswa']->id, 'tahun_ajaran_id' => $f['ganjil']->id, 'sumatif' => 60]);
    CatatanWali::create(['siswa_id' => $f['siswa']->id, 'tahun_ajaran_id' => $f['ganjil']->id, 'teks' => 'Catatan semester Ganjil']);
    $this->actingAs($f['wali'])->post('/guru/rapor/'.$f['rombel']->id.'/finalisasi')->assertRedirect()->assertSessionHasNoErrors();

    $this->actingAs($f['ortu'])->get('/orang-tua/rapor/'.$f['siswa']->id.'?periode='.$f['ganjil']->id)
        ->assertOk()->assertSee('Catatan semester Ganjil')
        ->assertViewHas('laporan', fn (array $laporan) => $laporan['mapel'][0]['nilai'] === 60 && $laporan['tahun']->semester === 'ganjil');
    $this->get('/orang-tua/rapor/'.$f['siswa']->id.'?periode='.$f['genap']->id)
        ->assertOk()->assertSee('Catatan semester Genap')
        ->assertViewHas('laporan', fn (array $laporan) => $laporan['mapel'][0]['nilai'] === 80 && $laporan['tahun']->semester === 'genap');
});

test('membuka rapor mencabut snapshot sampai finalisasi ulang', function () {
    $f = siapkanAkademikRegresi();
    $this->actingAs($f['wali'])->post('/guru/rapor/'.$f['rombel']->id.'/finalisasi')->assertRedirect()->assertSessionHasNoErrors();
    $arsip = ArsipRapor::where('siswa_id', $f['siswa']->id)->firstOrFail();

    $this->actingAs($f['admin'])->post('/admin/rapor/'.$f['rombel']->id.'/buka')->assertRedirect();

    $this->assertModelMissing($arsip);
    $this->actingAs($f['ortu'])->get('/orang-tua/rapor/'.$f['siswa']->id)->assertForbidden();
});

test('seluruh tampilan dan unduhan arsip tetap memakai snapshot', function (string $path) {
    $f = siapkanAkademikRegresi();
    $this->actingAs($f['wali'])->post('/guru/rapor/'.$f['rombel']->id.'/finalisasi')->assertRedirect()->assertSessionHasNoErrors();
    $arsip = ArsipRapor::where('siswa_id', $f['siswa']->id)->firstOrFail();

    $this->actingAs($f['ortu'])->get('/arsip-rapor/'.$arsip->id.$path)->assertOk();
})->with(['/p5', '/pratinjau', '/pratinjau-p5', '/unduh?kertas=A4', '/unduh?kertas=F4', '/unduh-p5?kertas=A4&pratinjau=1']);

test('orang tua lain tidak dapat mengunduh PDF arsip', function () {
    $f = siapkanAkademikRegresi();
    $this->actingAs($f['wali'])->post('/guru/rapor/'.$f['rombel']->id.'/finalisasi')->assertRedirect()->assertSessionHasNoErrors();
    $arsip = ArsipRapor::where('siswa_id', $f['siswa']->id)->firstOrFail();

    $this->actingAs(User::factory()->create(['role' => 'orang_tua']))->get('/arsip-rapor/'.$arsip->id.'/unduh')->assertForbidden();
});

test('penonaktifan akun menghapus sesi database dan mengganti token pengingat', function () {
    $user = User::factory()->create(['remember_token' => 'token-lama']);
    config(['session.driver' => 'database']);
    DB::table('sessions')->insert(['id' => 'sesi-lama', 'user_id' => $user->id, 'payload' => '', 'last_activity' => now()->timestamp]);

    $user->update(['is_active' => false]);

    $this->assertDatabaseMissing('sessions', ['id' => 'sesi-lama']);
    expect($user->fresh()->remember_token)->not->toBe('token-lama');
});

test('request JSON dari akun nonaktif ditolak tanpa data dashboard', function () {
    $user = User::factory()->create(['is_active' => false]);

    $this->actingAs($user)->getJson('/dashboard')->assertUnauthorized();

    $this->assertGuest();
});

test('rombel lama yang memiliki rapor final tidak dapat dihapus setelah kenaikan', function () {
    $f = siapkanAkademikRegresi();
    $this->actingAs($f['wali'])->post('/guru/rapor/'.$f['rombel']->id.'/finalisasi')->assertRedirect()->assertSessionHasNoErrors();
    $arsip = ArsipRapor::where('siswa_id', $f['siswa']->id)->firstOrFail();
    $f['siswa']->update(['rombel_id' => $f['tujuan']->id]);

    $this->actingAs($f['admin'])->delete('/admin/rombel/'.$f['rombel']->id)->assertRedirect()->assertSessionHasErrors('rombel');

    $this->assertModelExists($arsip);
    $this->assertModelExists($f['rombel']);
});

test('periode Genap yang memiliki rapor final tidak dapat dihapus', function () {
    $f = siapkanAkademikRegresi();
    $this->actingAs($f['wali'])->post('/guru/rapor/'.$f['rombel']->id.'/finalisasi')->assertRedirect()->assertSessionHasNoErrors();
    TahunAjaran::switchActiveTo($f['baru']);
    $arsip = ArsipRapor::where('siswa_id', $f['siswa']->id)->firstOrFail();

    $this->actingAs($f['admin'])->delete('/admin/tahun-ajaran/'.$f['genap']->id)->assertRedirect()->assertSessionHasErrors('tahun');

    $this->assertModelExists($arsip);
    $this->assertModelExists($f['genap']);
});

test('arsip rapor lama dapat diisi tanpa menimpa snapshot yang sudah tersimpan', function () {
    $f = siapkanAkademikRegresi();
    $final = FinalisasiRapor::create(['rombel_id' => $f['rombel']->id, 'tahun_ajaran_id' => $f['genap']->id, 'finalized_at' => now(), 'finalized_by' => $f['admin']->id]);

    $this->artisan('rapor:arsipkan')->assertSuccessful();
    CatatanWali::where('siswa_id', $f['siswa']->id)->update(['teks' => 'Diubah sesudah arsip']);
    $this->artisan('rapor:arsipkan')->assertSuccessful();

    $this->assertDatabaseHas('arsip_rapor', ['finalisasi_rapor_id' => $final->id, 'siswa_id' => $f['siswa']->id]);
    expect(ArsipRapor::where('siswa_id', $f['siswa']->id)->firstOrFail()->data['catatan'])->toBe('Catatan semester Genap');
});
