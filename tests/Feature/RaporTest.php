<?php

use App\Models\Absensi;
use App\Models\Ekskul;
use App\Models\FinalisasiRapor;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\NilaiEkskul;
use App\Models\Pengaturan;
use App\Models\ProjekP5;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tp;
use App\Models\User;
use App\Queries\RaporData;
use Illuminate\Support\Facades\Storage;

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

function lengkapiRapor(bool $denganAbsensi = true): void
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

    test()->actingAs($wali)->post('/guru/rapor/catatan', [
        'rombel_id' => $rombelId,
        'catatan' => [$siswaId => 'Anak yang rajin dan sopan.'],
    ])->assertSessionHasNoErrors();

    if ($denganAbsensi) {
        Absensi::create([
            'rombel_id' => $rombelId,
            'siswa_id' => $siswaId,
            'tanggal' => '2026-08-04',
            'status' => 'sakit',
        ]);
    }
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

test('finalisasi berhasil tanpa data presensi', function () {
    lengkapiRapor(denganAbsensi: false);

    $this->actingAs($this->wali)->post('/guru/rapor/'.$this->rombel->id.'/finalisasi')
        ->assertSessionHasNoErrors();

    expect(FinalisasiRapor::count())->toBe(1)
        ->and(app(RaporData::class)->untuk($this->siswa)['presensi'])
        ->toBe(['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0]);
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

test('halaman rapor admin membedakan siap difinalisasi dengan sudah final', function () {
    lengkapiRapor();

    $this->actingAs($this->admin)->get('/admin/rapor')
        ->assertOk()
        ->assertSee('Siap difinalisasi')
        ->assertDontSee('>Final<', false)
        ->assertSee('Finalisasi dilakukan oleh Guru Kelas')
        ->assertSee('Lengkap belum berarti final');

    $this->actingAs($this->wali)->post('/guru/rapor/'.$this->rombel->id.'/finalisasi')
        ->assertSessionHasNoErrors();

    $this->actingAs($this->admin)->get('/admin/rapor')
        ->assertOk()
        ->assertSee('>Final<', false)
        ->assertDontSee('Siap difinalisasi');
});

test('finalisasi lewat guru membuka naik semester ganjil ke genap', function () {
    lengkapiRapor();
    $genap = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'genap',
        'tanggal_mulai' => '2027-01-01',
        'tanggal_selesai' => '2027-06-30',
    ]);

    $this->actingAs($this->wali)->post('/guru/rapor/'.$this->rombel->id.'/finalisasi')
        ->assertSessionHasNoErrors();

    expect(FinalisasiRapor::where('rombel_id', $this->rombel->id)->where('tahun_ajaran_id', $this->rombel->tahun_ajaran_id)->exists())->toBeTrue();

    $this->actingAs($this->admin)->post('/admin/kenaikan/naik-semester')
        ->assertSessionHasNoErrors();

    expect(TahunAjaran::aktif()->id)->toBe($genap->id);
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

test('rapor hanya menampilkan ekskul wajib dan ekskul pilihan yang diikuti siswa', function () {
    $tahun = TahunAjaran::aktif();
    $pramuka = Ekskul::where('nama', 'Pramuka')->firstOrFail();
    $futsal = Ekskul::create(['nama' => 'Futsal', 'jenis' => Ekskul::PILIHAN]);
    $tahfiz = Ekskul::create(['nama' => 'Tahfiz', 'jenis' => Ekskul::PILIHAN]);

    NilaiEkskul::create([
        'ekskul_id' => $pramuka->id,
        'siswa_id' => $this->siswa->id,
        'tahun_ajaran_id' => $tahun->id,
        'predikat' => 'Baik',
        'deskripsi' => 'Rajin mengikuti kegiatan pramuka.',
    ]);
    NilaiEkskul::create([
        'ekskul_id' => $futsal->id,
        'siswa_id' => $this->siswa->id,
        'tahun_ajaran_id' => $tahun->id,
        'predikat' => 'Sangat Baik',
        'deskripsi' => 'Mahir menggiring bola.',
    ]);
    // Baris kosong (belum dinilai) tidak berarti siswa mengikuti ekskul pilihan.
    NilaiEkskul::create([
        'ekskul_id' => $tahfiz->id,
        'siswa_id' => $this->siswa->id,
        'tahun_ajaran_id' => $tahun->id,
        'predikat' => null,
        'deskripsi' => null,
    ]);

    $nama = collect(app(RaporData::class)->untuk($this->siswa)['ekskul'])
        ->map(fn (array $row) => $row['ekskul']->nama)
        ->all();

    expect($nama)->toContain('Pramuka', 'Futsal')
        ->not->toContain('Tahfiz');
});

test('ekskul wajib tetap tampil di rapor meski belum dinilai', function () {
    $nama = collect(app(RaporData::class)->untuk($this->siswa)['ekskul'])
        ->map(fn (array $row) => $row['ekskul']->nama)
        ->all();

    expect($nama)->toBe(['Pramuka']);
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
        ->assertSee('BSH')
        ->assertSee('<a href="'.route('guru.rapor.index').'" class="hover:text-primary hover:underline">Rapor</a>', false)
        ->assertSee('<span class="font-semibold text-on-surface">Detail Rapor P5</span>', false);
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

test('pratinjau pdf tampil inline sedangkan unduhan tetap attachment', function () {
    lengkapiRapor();

    $rombel = '/guru/rapor/'.$this->rombel->id;
    $siswa = $rombel.'/siswa/'.$this->siswa->id;

    foreach ([$siswa.'/unduh?kertas=A4&pratinjau=1', $siswa.'/unduh-p5?kertas=A4&pratinjau=1', $rombel.'/unduh?kertas=A4&pratinjau=1'] as $url) {
        $respon = $this->actingAs($this->wali)->get($url);

        $respon->assertOk()->assertHeader('content-type', 'application/pdf');
        expect($respon->headers->get('content-disposition'))->toStartWith('inline');
    }

    $unduh = $this->actingAs($this->wali)->get($siswa.'/unduh?kertas=A4');

    expect($unduh->headers->get('content-disposition'))->toStartWith('attachment');
});

test('halaman pratinjau menampilkan iframe pdf untuk rapor p5 dan kolektif', function () {
    lengkapiRapor();

    $rombel = '/guru/rapor/'.$this->rombel->id;
    $siswa = $rombel.'/siswa/'.$this->siswa->id;

    foreach ([$siswa.'/pratinjau', $siswa.'/pratinjau-p5', $rombel.'/pratinjau'] as $url) {
        $this->actingAs($this->wali)->get($url)
            ->assertOk()
            ->assertSee('<iframe', false)
            ->assertSee('pratinjau=1', false);
    }

    $this->actingAs($this->wali)->get($siswa.'/pratinjau?kertas=F4')
        ->assertOk()
        ->assertSee('Unduh F4');

    $this->actingAs($this->admin)->get('/admin/rapor/'.$this->rombel->id.'/siswa/'.$this->siswa->id.'/pratinjau')
        ->assertOk()
        ->assertSee('<iframe', false);
});

test('matriks peran rapor', function () {
    $mapel = User::factory()->create(['role' => 'guru_mapel']);

    $this->actingAs($mapel)->get('/guru/rapor')->assertForbidden();
    $this->actingAs($mapel)->get('/guru/rapor/'.$this->rombel->id)->assertForbidden();
    $this->actingAs($this->ortu)->get('/guru/rapor')->assertForbidden();
    $this->actingAs($this->ortu)->get('/admin/rapor')->assertForbidden();
});

test('pdf rapor memuat baris kop dinas dan tanggal di kolom kepala sekolah', function () {
    lengkapiRapor();

    Pengaturan::current()->update([
        'pemerintah' => 'Pemerintah Kab. Sleman',
        'dinas_pendidikan' => 'Dinas Pendidikan Kab. Sleman',
        'kota' => 'Probolinggo',
        'nip_kepala_sekolah' => '197012311994031001',
    ]);

    $laporan = app(RaporData::class)->untuk($this->siswa);
    $tanggal = $laporan['pengesahan']['tanggal'];
    $namaOrtu = $laporan['pengesahan']['ortu']->name ?? '....................';
    $namaWali = $laporan['pengesahan']['wali']->name ?? '....................';
    $namaKepala = $laporan['pengesahan']['kepala'] ?? '....................';

    $html = view('rapor.pdf', ['laporans' => [$laporan]])->render();

    expect($html)
        ->toContain('<div class="kop-atas">Pemerintah Kab. Sleman</div>')
        ->toContain('<div class="kop-atas kop-atas-dinas">Dinas Pendidikan Kab. Sleman</div>')
        ->toContain('<p class="ttd-tanggal">Probolinggo, '.$tanggal.'</p>')
        ->toContain('<p class="ttd-mengetahui">Mengetahui,</p>')
        ->toContain('<span class="label">Nama</span><span class="titik">:</span>')
        ->toContain('<span class="label">NIS / NISN</span><span class="titik">:</span>')
        ->toContain('<th style="width: 33%;">Muatan Pelajaran</th><th style="width: 12%;">Nilai</th>')
        ->toContain('<th style="width: 33%;">Kegiatan</th><th style="width: 12%;">Predikat</th>')
        ->toContain('<td>Kepala Sekolah<br><br><div class="ruang">')
        ->toContain('<strong>'.$namaOrtu.'</strong>')
        ->toContain('<strong>'.$namaWali.'</strong>')
        ->toContain('<strong>'.$namaKepala.'</strong>')
        ->toContain('NIP 197012311994031001')
        ->not->toContain('<br>( ')
        ->not->toContain($tanggal.'<br>Wali Kelas');

    $htmlP5 = view('rapor.pdf_p5', ['laporans' => [$laporan]])->render();

    expect($htmlP5)
        ->toContain('<div class="kop-atas kop-atas-dinas">Dinas Pendidikan Kab. Sleman</div>')
        ->toContain('<p class="ttd-tanggal">Probolinggo, '.$tanggal.'</p>')
        ->toContain('<p class="ttd-mengetahui">Mengetahui,</p>')
        ->toContain('<td>Kepala Sekolah<br><br><div class="ruang">')
        ->toContain('<strong>'.$namaWali.'</strong>')
        ->toContain('<strong>'.$namaKepala.'</strong>')
        ->toContain('NIP 197012311994031001')
        ->not->toContain('<br>( ')
        ->not->toContain($tanggal.'<br>Wali Kelas');

    expect($html)->toContain('NIP ....................')
        ->and($htmlP5)->toContain('NIP ....................');

    $this->wali->update(['nip' => '198001012005011002']);

    $laporanWali = app(RaporData::class)->untuk($this->siswa->fresh());
    $htmlWali = view('rapor.pdf', ['laporans' => [$laporanWali]])->render();
    $htmlP5Wali = view('rapor.pdf_p5', ['laporans' => [$laporanWali]])->render();

    expect($htmlWali)->toContain('NIP 198001012005011002')
        ->and($htmlP5Wali)->toContain('NIP 198001012005011002');
});

test('tanggal pengesahan memakai titik-titik saat kota belum diisi', function () {
    lengkapiRapor();

    Pengaturan::current()->update(['kota' => null]);

    $laporan = app(RaporData::class)->untuk($this->siswa);
    $tanggal = $laporan['pengesahan']['tanggal'];

    expect(view('rapor.pdf', ['laporans' => [$laporan]])->render())
        ->toContain('<p class="ttd-tanggal">...................., '.$tanggal.'</p>')
        ->and(view('rapor.pdf_p5', ['laporans' => [$laporan]])->render())
        ->toContain('<p class="ttd-tanggal">...................., '.$tanggal.'</p>');
});

test('pdf rapor menampilkan logo sekolah dari disk publik', function () {
    lengkapiRapor();
    Storage::fake('public');
    Storage::disk('public')->put('logo/uji.png', 'isi-logo');

    Pengaturan::current()->update(['logo_path' => 'logo/uji.png']);

    $laporan = app(RaporData::class)->untuk($this->siswa);
    $pathLogo = Storage::disk('public')->path('logo/uji.png');

    expect(view('rapor.pdf', ['laporans' => [$laporan]])->render())
        ->toContain('<img src="'.$pathLogo.'"')
        ->and(view('rapor.pdf_p5', ['laporans' => [$laporan]])->render())
        ->toContain('<img src="'.$pathLogo.'"');

    Pengaturan::current()->update(['logo_path' => null]);
    $laporanTanpaLogo = app(RaporData::class)->untuk($this->siswa);

    expect(view('rapor.pdf', ['laporans' => [$laporanTanpaLogo]])->render())
        ->not->toContain('<img src="');
});

test('orang tua mengunduh rapor anaknya sendiri', function () {
    lengkapiRapor();

    $rombel = Rombel::where('nama', '4A')->first();
    $admin = User::where('role', 'admin')->first();
    FinalisasiRapor::create([
        'rombel_id' => $rombel->id,
        'tahun_ajaran_id' => $rombel->tahunAjaran->id,
        'finalized_at' => now(),
        'finalized_by' => $admin->id,
    ]);

    $milik = '/orang-tua/rapor/'.$this->siswa->id.'/unduh?kertas=A4';
    $milikP5 = '/orang-tua/rapor/'.$this->siswa->id.'/unduh-p5?kertas=A4';

    $this->actingAs($this->ortu)->get('/orang-tua/rapor')
        ->assertOk()
        ->assertSee('Anak Uji');

    $this->actingAs($this->ortu)->get($milik)->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->actingAs($this->ortu)->get($milikP5)->assertOk()->assertHeader('content-type', 'application/pdf');

    $this->actingAs($this->ortu)->get('/orang-tua/rapor/'.$this->siswa->id.'/pratinjau')
        ->assertOk()
        ->assertSee('<iframe', false)
        ->assertSee('pratinjau=1', false);

    $this->actingAs($this->ortu)->get('/orang-tua/rapor/'.$this->siswa->id)
        ->assertOk()
        ->assertSee('/orang-tua/rapor/'.$this->siswa->id.'/pratinjau', false)
        ->assertSee('/orang-tua/rapor/'.$this->siswa->id.'/unduh?kertas=A4', false);

    $inline = $this->actingAs($this->ortu)->get('/orang-tua/rapor/'.$this->siswa->id.'/unduh?kertas=A4&pratinjau=1');

    expect($inline->headers->get('content-disposition'))->toStartWith('inline');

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

test('pratinjau orang tua terkunci sebelum rapor difinalisasi', function () {
    lengkapiRapor();

    $this->actingAs($this->ortu)->get('/orang-tua/rapor/'.$this->siswa->id.'/pratinjau')->assertForbidden();
    $this->actingAs($this->ortu)->get('/orang-tua/rapor/'.$this->siswa->id.'/unduh?pratinjau=1')->assertForbidden();
});
