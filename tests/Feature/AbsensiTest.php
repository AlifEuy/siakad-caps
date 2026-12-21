<?php

use App\Models\Absensi;
use App\Models\AbsensiLog;
use App\Models\Pengaturan;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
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
    ]);
    Carbon::setTestNow(Carbon::parse('2026-10-14 08:00:00'));
    Pengaturan::current()->update(['hari_libur' => 'minggu', 'jam_pulang' => '13:00']);
});

afterEach(function () {
    Carbon::setTestNow();
});

function presensi(array $extra = []): array
{
    $siswa = Siswa::first();

    return [
        'rombel_id' => Rombel::first()->id,
        'tanggal' => '2026-10-14',
        'presensi' => [
            $siswa->id => ['status' => 'hadir', 'catatan' => null],
        ],
        ...$extra,
    ];
}

test('guru kelas bisa menginput absensi rombelnya', function () {
    $siswa2 = Siswa::create([
        'nis' => '002',
        'nisn' => '1234567891',
        'nama' => 'Anak Kedua',
        'jk' => 'P',
        'tanggal_lahir' => '2018-06-01',
        'rombel_id' => $this->rombel->id,
    ]);

    $response = $this->actingAs($this->wali)->post('/guru/absensi', presensi([
        'presensi' => [
            $this->siswa->id => ['status' => 'sakit', 'catatan' => 'Demam'],
            $siswa2->id => ['status' => 'hadir', 'catatan' => null],
        ],
    ]));

    $response->assertSessionHasNoErrors();
    expect(Absensi::count())->toBe(2)
        ->and(Absensi::where('siswa_id', $this->siswa->id)->first()->status)->toBe('sakit');
    expect(AbsensiLog::where('aksi', 'disimpan')->exists())->toBeTrue();
});

test('siswa tanpa isian default hadir', function () {
    Siswa::create([
        'nis' => '002',
        'nisn' => '1234567891',
        'nama' => 'Anak Kedua',
        'jk' => 'P',
        'tanggal_lahir' => '2018-06-01',
        'rombel_id' => $this->rombel->id,
    ]);

    $this->actingAs($this->wali)->post('/guru/absensi', presensi());

    expect(Absensi::count())->toBe(2);
});

test('guru tidak bisa mengisi rombel lain', function () {
    $waliLain = User::factory()->create(['role' => 'guru_kelas']);
    $rombelLain = Rombel::create([
        'tahun_ajaran_id' => $this->rombel->tahun_ajaran_id,
        'tingkat' => 4,
        'nama' => '4B',
        'wali_user_id' => $waliLain->id,
    ]);

    $this->actingAs($this->wali)->post('/guru/absensi', presensi(['rombel_id' => $rombelLain->id]))
        ->assertForbidden();
});

test('tanggal depan dan hari libur ditolak', function () {
    $this->actingAs($this->wali)->post('/guru/absensi', presensi(['tanggal' => '2026-10-15']))
        ->assertSessionHasErrors('tanggal');

    $this->actingAs($this->wali)->post('/guru/absensi', presensi(['tanggal' => '2026-10-18']))
        ->assertSessionHasErrors('tanggal');
});

test('lewat jam pulang presensi terkunci', function () {
    Carbon::setTestNow(Carbon::parse('2026-10-14 14:00:00'));

    $lihat = $this->actingAs($this->wali)->get('/guru/absensi?rombel_id='.$this->rombel->id.'&tanggal=2026-10-14');
    $lihat->assertOk()->assertSee('Terkunci');

    $this->actingAs($this->wali)->post('/guru/absensi', presensi())->assertSessionHasErrors('tanggal');
    expect(Absensi::count())->toBe(0);
});

test('admin monitoring saja: tidak bisa menginput, bisa kunci', function () {
    $this->actingAs($this->admin)->post('/guru/absensi', presensi())->assertForbidden();

    $this->actingAs($this->admin)->get('/guru/absensi')->assertForbidden();

    $this->actingAs($this->admin)->get('/admin/absensi?tanggal=2026-10-14')
        ->assertOk()->assertSee('4A')->assertSee('Monitoring Absensi');

    $this->actingAs($this->admin)->post('/admin/absensi/kunci', [
        'rombel_id' => $this->rombel->id,
        'tanggal' => '2026-10-14',
    ])->assertSessionHasNoErrors();

    $this->actingAs($this->wali)->post('/guru/absensi', presensi())->assertSessionHasErrors('tanggal');
});

test('admin melihat detail read-only', function () {
    $this->actingAs($this->admin)->get("/admin/absensi/{$this->rombel->id}/2026-10-14")
        ->assertOk()
        ->assertSee('Anak Uji')
        ->assertDontSee('name="presensi')
        ->assertSee("initTabelData('#tabel-absensi'", false);
});

test('kunci absensi hanya oleh admin', function () {
    $mapel = User::factory()->create(['role' => 'guru_mapel']);

    $this->actingAs($mapel)->post('/admin/absensi/kunci', [
        'rombel_id' => $this->rombel->id,
        'tanggal' => '2026-10-14',
    ])->assertForbidden();

    $this->actingAs($this->admin)->post('/admin/absensi/kunci', [
        'rombel_id' => $this->rombel->id,
        'tanggal' => '2026-10-14',
    ])->assertSessionHasNoErrors();

    $this->actingAs($this->wali)->get('/guru/absensi?rombel_id='.$this->rombel->id.'&tanggal=2026-10-14')
        ->assertOk()->assertSee('Terkunci');
    $this->actingAs($this->wali)->post('/guru/absensi', presensi())->assertSessionHasErrors('tanggal');

    $this->actingAs($this->admin)->post('/admin/absensi/buka', [
        'rombel_id' => $this->rombel->id,
        'tanggal' => '2026-10-14',
    ]);
    $this->actingAs($this->wali)->post('/guru/absensi', presensi())->assertSessionHasNoErrors();
    expect(AbsensiLog::where('aksi', 'dikunci')->exists())->toBeTrue();
});

test('guru lain tidak bisa mengunci rombel orang', function () {
    $lain = User::factory()->create(['role' => 'guru_kelas']);

    $this->actingAs($lain)->post('/admin/absensi/kunci', [
        'rombel_id' => $this->rombel->id,
        'tanggal' => '2026-10-14',
    ])->assertForbidden();
});

test('admin bisa membuka kunci dan tercatat di log', function () {
    Carbon::setTestNow(Carbon::parse('2026-10-14 14:00:00'));

    $buka = $this->actingAs($this->admin)->post('/admin/absensi/buka', [
        'rombel_id' => $this->rombel->id,
        'tanggal' => '2026-10-14',
    ]);
    $buka->assertSessionHasNoErrors();

    $simpan = $this->actingAs($this->wali)->post('/guru/absensi', presensi());
    $simpan->assertSessionHasNoErrors();
    expect(Absensi::count())->toBe(1);
    expect(AbsensiLog::where('aksi', 'dibuka_admin')->exists())->toBeTrue();
});

test('sakit ber bukti ditandai terverifikasi', function () {
    Storage::fake('public');

    $response = $this->actingAs($this->wali)->post('/guru/absensi', [
        'rombel_id' => $this->rombel->id,
        'tanggal' => '2026-10-14',
        'presensi' => [
            $this->siswa->id => ['status' => 'sakit', 'catatan' => null],
        ],
        'bukti' => [
            $this->siswa->id => UploadedFile::fake()->image('surat.jpg'),
        ],
    ]);

    $response->assertSessionHasNoErrors();
    expect(Absensi::first()->terverifikasi)->toBeTrue();
});

test('rekap menampilkan hitungan benar', function () {
    Absensi::create([
        'rombel_id' => $this->rombel->id,
        'siswa_id' => $this->siswa->id,
        'tanggal' => '2026-10-13',
        'status' => 'alpa',
    ]);
    Absensi::create([
        'rombel_id' => $this->rombel->id,
        'siswa_id' => $this->siswa->id,
        'tanggal' => '2026-10-14',
        'status' => 'hadir',
    ]);

    $response = $this->actingAs($this->wali)->get('/admin/absensi/'.$this->rombel->id.'/2026-10-14');

    $response->assertForbidden();

    $adminLihat = $this->actingAs($this->admin)->get('/admin/absensi/'.$this->rombel->id.'/2026-10-14');

    $adminLihat->assertOk()->assertSee('2 catatan');
});

test('guru mapel preview dan ortu ditolak', function () {
    $mapel = User::factory()->create(['role' => 'guru_mapel']);
    $ortu = User::factory()->create(['role' => 'orang_tua']);

    $this->actingAs($mapel)->get('/guru/absensi?rombel_id='.$this->rombel->id)->assertForbidden();
    $this->actingAs($mapel)->post('/guru/absensi', presensi())->assertForbidden();
    $this->actingAs($ortu)->get('/guru/absensi')->assertForbidden();
});

test('status tersimpan terpilih kembali saat dibuka ulang', function () {
    $this->actingAs($this->wali)->post('/guru/absensi', [
        'rombel_id' => $this->rombel->id,
        'tanggal' => '2026-10-14',
        'presensi' => [
            $this->siswa->id => ['status' => 'sakit', 'catatan' => 'Demam'],
        ],
    ])->assertSessionHasNoErrors();

    $html = $this->actingAs($this->wali)
        ->get('/guru/absensi?rombel_id='.$this->rombel->id.'&tanggal=2026-10-14')
        ->assertOk()
        ->getContent();

    expect(preg_match_all('/data-siswa="'.$this->siswa->id.'" value="sakit"[^>]*checked/', $html))->toBe(2)
        ->and(preg_match_all('/data-siswa="'.$this->siswa->id.'" value="hadir"[^>]*checked/', $html))->toBe(0)
        ->and(substr_count($html, 'name="presensi['.$this->siswa->id.'][status]"'))->toBe(4)
        ->and(substr_count($html, 'value="Demam"'))->toBe(2)
        ->and(Absensi::where('siswa_id', $this->siswa->id)->first()->catatan)->toBe('Demam');
});
