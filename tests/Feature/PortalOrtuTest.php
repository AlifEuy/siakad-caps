<?php

use App\Models\Absensi;
use App\Models\FinalisasiRapor;
use App\Models\Jadwal;
use App\Models\Kenaikan;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Pendaftar;
use App\Models\Pengumuman;
use App\Models\PpdbPeriode;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tp;
use App\Models\User;

beforeEach(function () {
    $this->ortu = User::factory()->create(['role' => 'orang_tua']);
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
    $this->anak1 = Siswa::create([
        'nis' => '001',
        'nisn' => '1234567890',
        'nama' => 'Anak Pertama',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
        'rombel_id' => $this->rombel->id,
        'ortu_user_id' => $this->ortu->id,
    ]);
    $this->anak2 = Siswa::create([
        'nis' => '002',
        'nisn' => '1234567891',
        'nama' => 'Anak Kedua',
        'jk' => 'P',
        'tanggal_lahir' => '2019-06-01',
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
        'pengajar_user_id' => $wali->id,
    ]);
    $tp = Tp::create(['mapel_id' => $mtk->id, 'fase' => 'B', 'urutan' => 1, 'kompetensi' => 'Perkalian']);
    $tp->kktp()->create([
        'ambang' => 70,
        'perlu_bimbingan' => 'PB',
        'cukup' => 'C',
        'baik' => 'B',
        'sangat_baik' => 'SB',
    ]);
    Nilai::create(['tp_id' => $tp->id, 'siswa_id' => $this->anak1->id, 'tahun_ajaran_id' => TahunAjaran::aktif()->id, 'sumatif' => 80, 'deskripsi' => 'Baik dan mandiri']);
    Absensi::create(['rombel_id' => $this->rombel->id, 'siswa_id' => $this->anak1->id, 'tanggal' => now()->toDateString(), 'status' => 'hadir']);
    Absensi::create(['rombel_id' => $this->rombel->id, 'siswa_id' => $this->anak1->id, 'tanggal' => '2026-08-04', 'status' => 'sakit']);
    FinalisasiRapor::create(['rombel_id' => $this->rombel->id, 'tahun_ajaran_id' => $tahun->id, 'finalized_at' => now(), 'finalized_by' => User::factory()->create(['role' => 'admin'])->id]);
    Pengumuman::create(['judul' => 'Info Ortu', 'isi' => 'Pengumuman untuk orang tua.', 'target' => 'orang_tua']);
    Pengumuman::create(['judul' => 'Info Guru', 'isi' => 'Khusus guru.', 'target' => 'guru']);
});

test('pemilih anak mengikuti anak aktif dan menolak anak orang lain', function () {
    $lain = Siswa::create([
        'nis' => '009',
        'nisn' => '9999999999',
        'nama' => 'Anak Tetangga',
        'jk' => 'L',
        'tanggal_lahir' => '2018-01-01',
        'rombel_id' => $this->rombel->id,
        'ortu_user_id' => User::factory()->create(['role' => 'orang_tua'])->id,
    ]);

    // Default: anak pertama urut nama.
    $this->actingAs($this->ortu)->get('/orang-tua')
        ->assertOk()
        ->assertSee('Anak Kedua');

    $this->actingAs($this->ortu)->get('/orang-tua?anak_id='.$this->anak1->id)
        ->assertOk()
        ->assertSee('Anak Pertama');

    $this->actingAs($this->ortu)->get('/orang-tua?anak_id='.$lain->id)->assertNotFound();
});

test('beranda memuat identitas presensi nilai pengumuman dan rapor', function () {
    $this->actingAs($this->ortu)->get('/orang-tua?anak_id='.$this->anak1->id)
        ->assertOk()
        ->assertSee('Anak Pertama')
        ->assertSee('Kelas 4A')
        ->assertSee('Hadir')
        ->assertSee('Matematika')
        ->assertSee('Info Ortu')
        ->assertDontSee('Info Guru')
        ->assertSee('Lihat Online');
});

test('halaman nilai menampilkan predikat ketuntasan', function () {
    $this->actingAs($this->ortu)->get('/orang-tua/nilai?anak_id='.$this->anak1->id)
        ->assertOk()
        ->assertSee('Tuntas')
        ->assertSee('Baik dan mandiri');
});

test('halaman kehadiran memakai datatables', function () {
    $this->actingAs($this->ortu)->get('/orang-tua/kehadiran?anak_id='.$this->anak1->id)
        ->assertOk()
        ->assertSee("initTabelData('#tabel-kehadiran'", false)
        ->assertSee('Sakit');
});

test('buku rapor membedakan terbaru dan arsip', function () {
    $lama = TahunAjaran::create([
        'nama' => '2025/2026',
        'semester' => 'genap',
        'tanggal_mulai' => '2026-01-01',
        'tanggal_selesai' => '2026-06-30',
        'aktif' => false,
    ]);
    $rombelLama = Rombel::create([
        'tahun_ajaran_id' => $lama->id,
        'tingkat' => 3,
        'nama' => '3A',
        'wali_user_id' => User::factory()->create(['role' => 'guru_kelas'])->id,
    ]);
    Kenaikan::create([
        'siswa_id' => $this->anak1->id,
        'tahun_ajaran_id' => $lama->id,
        'rombel_asal_id' => $rombelLama->id,
        'rombel_tujuan_id' => $this->rombel->id,
        'keputusan' => 'naik',
    ]);

    $this->actingAs($this->ortu)->get('/orang-tua/buku-rapor?anak_id='.$this->anak1->id)
        ->assertOk()
        ->assertSee('Terbaru')
        ->assertSee('Arsip');
});

test('status PPDB tampil bila ada pendaftaran tertaut', function () {
    $periode = PpdbPeriode::create([
        'nama' => 'PPDB 2026',
        'tahun_ajaran_id' => TahunAjaran::aktif()->id,
        'tanggal_mulai' => '2026-05-01',
        'tanggal_selesai' => '2026-06-30',
        'kuota' => 28,
        'kuota_zonasi' => 20,
        'kuota_afirmasi' => 5,
        'kuota_pindah' => 3,
    ]);
    Pendaftar::create([
        'periode_id' => $periode->id,
        'no_registrasi' => 'REG-001',
        'jalur' => 'zonasi',
        'nama' => 'Anak Pertama',
        'nik' => '1234567890123456',
        'tempat_lahir' => 'Kota',
        'tanggal_lahir' => '2018-05-01',
        'jk' => 'L',
        'agama' => 'Islam',
        'alamat' => 'Jl. Mawar',
        'ortu_nama' => 'Ortu',
        'ortu_kontak' => '0812',
        'status' => 'terverifikasi',
        'siswa_id' => $this->anak1->id,
    ]);

    $this->actingAs($this->ortu)->get('/orang-tua')
        ->assertOk()
        ->assertSee('Terverifikasi');
});

test('pratinjau hanya untuk anak sendiri', function () {
    $this->actingAs($this->ortu)->get('/orang-tua/rapor/'.$this->anak1->id)
        ->assertOk()
        ->assertSee('Matematika');

    $lain = Siswa::create([
        'nis' => '009',
        'nisn' => '9999999999',
        'nama' => 'Anak Tetangga',
        'jk' => 'L',
        'tanggal_lahir' => '2018-01-01',
        'rombel_id' => $this->rombel->id,
    ]);

    $this->actingAs($this->ortu)->get('/orang-tua/rapor/'.$lain->id)->assertNotFound();
});

test('admin dan guru ditolak masuk portal', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $guru = User::factory()->create(['role' => 'guru_kelas']);

    foreach (['/', '/nilai', '/kehadiran', '/buku-rapor'] as $path) {
        $this->actingAs($admin)->get('/orang-tua'.$path)->assertForbidden();
        $this->actingAs($guru)->get('/orang-tua'.$path)->assertForbidden();
    }
});
