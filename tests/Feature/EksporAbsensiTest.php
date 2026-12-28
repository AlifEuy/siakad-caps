<?php

use App\Models\Absensi;
use App\Models\Pengaturan;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->wali = User::factory()->create(['role' => 'guru_kelas']);
    $tahun = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'ganjil', 'aktif' => true]);
    $this->rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => $this->wali->id,
    ]);
    $this->siswa = Siswa::create([
        'nis' => '001', 'nama' => 'Anak Uji', 'jk' => 'L',
        'tanggal_lahir' => '2018-05-01', 'rombel_id' => $this->rombel->id,
    ]);
});

function parameterEksporAbsensi(array $extra = []): array
{
    return [
        'mulai' => '2026-10-13',
        'selesai' => '2026-10-14',
        'format' => 'csv',
        ...$extra,
    ];
}

test('tamu diarahkan ke login saat mengunduh absensi', function (string $area) {
    $this->get('/'.$area.'/absensi/ekspor?'.http_build_query(parameterEksporAbsensi()))
        ->assertRedirect('/login');
})->with(['admin', 'guru']);

test('guru mapel dan orang tua tidak dapat mengekspor absensi', function (string $role) {
    $user = User::factory()->create(['role' => $role]);

    $this->actingAs($user)->get('/guru/absensi/ekspor?'.http_build_query(parameterEksporAbsensi([
        'rombel_id' => $this->rombel->id,
    ])))->assertForbidden();
})->with(['guru_mapel', 'orang_tua']);

test('guru kelas tidak dapat mengekspor rombel guru lain', function () {
    $lain = User::factory()->create(['role' => 'guru_kelas']);

    $this->actingAs($lain)->get('/guru/absensi/ekspor?'.http_build_query(parameterEksporAbsensi([
        'rombel_id' => $this->rombel->id,
    ])))->assertForbidden();
});

test('guru kelas wajib memilih rombel untuk ekspor', function () {
    $this->actingAs($this->wali)->getJson('/guru/absensi/ekspor?'.http_build_query(parameterEksporAbsensi()))
        ->assertUnprocessable()->assertJsonValidationErrors('rombel_id');
});

test('ekspor menolak periode dan format tidak valid', function (array $input, string $field) {
    $this->actingAs($this->admin)->getJson('/admin/absensi/ekspor?'.http_build_query($input))
        ->assertUnprocessable()->assertJsonValidationErrors($field);
})->with([
    'tanggal wajib diisi' => [[], 'mulai'],
    'tanggal tidak valid' => [parameterEksporAbsensi(['mulai' => '2026-02-30']), 'mulai'],
    'periode terbalik' => [parameterEksporAbsensi(['selesai' => '2026-10-12']), 'selesai'],
    'format tidak didukung' => [parameterEksporAbsensi(['format' => 'html']), 'format'],
    'rombel tidak ditemukan' => [parameterEksporAbsensi(['rombel_id' => 99999]), 'rombel_id'],
]);

test('csv hanya memuat catatan tersimpan pada rombel dan rentang terpilih termasuk batas tanggal', function () {
    foreach (['2026-10-12', '2026-10-13', '2026-10-14', '2026-10-15'] as $tanggal) {
        Absensi::create([
            'rombel_id' => $this->rombel->id, 'siswa_id' => $this->siswa->id,
            'tanggal' => $tanggal, 'status' => 'sakit', 'catatan' => 'Demam, istirahat',
        ]);
    }
    $lain = Rombel::create([
        'tahun_ajaran_id' => $this->rombel->tahun_ajaran_id, 'tingkat' => 4, 'nama' => '4B',
        'wali_user_id' => User::factory()->create(['role' => 'guru_kelas'])->id,
    ]);
    Absensi::create([
        'rombel_id' => $lain->id, 'siswa_id' => $this->siswa->id,
        'tanggal' => '2026-10-14', 'status' => 'alpa',
    ]);
    $this->siswa->update(['status' => 'nonaktif', 'rombel_id' => $lain->id]);

    $response = $this->actingAs($this->admin)->get('/admin/absensi/ekspor?'.http_build_query(parameterEksporAbsensi([
        'rombel_id' => $this->rombel->id,
    ])))->assertOk()->assertDownload('absensi-4a-2026-10-13-2026-10-14.csv');
    $csv = file_get_contents($response->baseResponse->getFile()->getPathname());

    expect($csv)->toContain('2026-10-13', '2026-10-14', '001', 'Anak Uji', 'Sakit', 'Demam, istirahat')
        ->not->toContain('2026-10-12', '2026-10-15', '4B', 'Alpa');
    expect(substr_count($csv, 'Anak Uji'))->toBe(2);
});

test('admin dapat mengekspor semua rombel sedangkan guru mengunduh rombelnya', function () {
    Absensi::create([
        'rombel_id' => $this->rombel->id, 'siswa_id' => $this->siswa->id,
        'tanggal' => '2026-10-14', 'status' => 'hadir',
    ]);

    $admin = $this->actingAs($this->admin)->get('/admin/absensi/ekspor?'.http_build_query(parameterEksporAbsensi()))
        ->assertOk()->assertDownload('absensi-semua-rombel-2026-10-13-2026-10-14.csv');
    expect(file_get_contents($admin->baseResponse->getFile()->getPathname()))->toContain('Anak Uji', 'Hadir');

    $guru = $this->actingAs($this->wali)->get('/guru/absensi/ekspor?'.http_build_query(parameterEksporAbsensi([
        'rombel_id' => $this->rombel->id,
    ])))->assertOk()->assertDownload();
    expect(file_get_contents($guru->baseResponse->getFile()->getPathname()))->toContain('Anak Uji');
});

test('excel mempertahankan nol awal nis dan memperlakukan catatan sebagai teks', function () {
    Absensi::create([
        'rombel_id' => $this->rombel->id, 'siswa_id' => $this->siswa->id,
        'tanggal' => '2026-10-14', 'status' => 'izin', 'catatan' => '=1+1',
    ]);

    $response = $this->actingAs($this->wali)->get('/guru/absensi/ekspor?'.http_build_query(parameterEksporAbsensi([
        'rombel_id' => $this->rombel->id, 'format' => 'xlsx',
    ])))->assertOk()->assertDownload('absensi-4a-2026-10-13-2026-10-14.xlsx');
    $sheet = IOFactory::load($response->baseResponse->getFile()->getPathname())->getActiveSheet();

    expect($sheet->getCell('D2')->getValue())->toBe('001');
    expect($sheet->getCell('G2')->getValue())->toBe('=1+1');
    expect($sheet->getCell('G2')->getDataType())->toBe(DataType::TYPE_STRING);
});

test('csv mencegah catatan dibaca sebagai formula spreadsheet', function (string $catatan) {
    Absensi::create([
        'rombel_id' => $this->rombel->id, 'siswa_id' => $this->siswa->id,
        'tanggal' => '2026-10-14', 'status' => 'izin', 'catatan' => $catatan,
    ]);

    $response = $this->actingAs($this->admin)->get('/admin/absensi/ekspor?'.http_build_query(parameterEksporAbsensi()))
        ->assertOk();
    $file = fopen($response->baseResponse->getFile()->getPathname(), 'r');
    fgetcsv($file, escape: '');
    $row = fgetcsv($file, escape: '');
    fclose($file);

    expect($row[6])->toBe("'".$catatan);
})->with(['=1+1', '+1+1', '-1+1', '@SUM(1)', "\t=1+1"]);

test('pdf dapat diunduh untuk periode dengan dan tanpa catatan', function (bool $ada) {
    if ($ada) {
        Absensi::create([
            'rombel_id' => $this->rombel->id, 'siswa_id' => $this->siswa->id,
            'tanggal' => '2026-10-14', 'status' => 'hadir',
        ]);
    }

    $response = $this->actingAs($this->admin)->get('/admin/absensi/ekspor?'.http_build_query(parameterEksporAbsensi([
        'format' => 'pdf',
    ])))->assertOk()->assertDownload('absensi-semua-rombel-2026-10-13-2026-10-14.pdf')
        ->assertHeader('content-type', 'application/pdf');

    expect($response->getContent())->toStartWith('%PDF-');
})->with(['berisi catatan' => true, 'belum ada catatan' => false]);

test('csv kosong tetap memiliki judul kolom tanpa menciptakan absensi hadir', function () {
    $response = $this->actingAs($this->admin)->get('/admin/absensi/ekspor?'.http_build_query(parameterEksporAbsensi()))
        ->assertOk()->assertDownload();
    $csv = file_get_contents($response->baseResponse->getFile()->getPathname());

    expect($csv)->toContain('Tanggal', 'Rombel', 'NIS', 'Status')->not->toContain('Anak Uji', 'Hadir');
    $this->assertDatabaseCount('absensi', 0);
});

test('laporan pdf menampilkan ringkasan dan mengamankan catatan siswa', function () {
    $absensi = Absensi::create([
        'rombel_id' => $this->rombel->id, 'siswa_id' => $this->siswa->id,
        'tanggal' => '2026-10-14', 'status' => 'sakit', 'catatan' => '<script>alert(1)</script>',
    ])->load(['siswa', 'rombel.tahunAjaran']);

    $view = $this->view('absensi.pdf', [
        'sekolah' => Pengaturan::current(),
        'rombel' => $this->rombel->load('tahunAjaran'),
        'mulai' => Carbon::parse('2026-10-13'),
        'selesai' => Carbon::parse('2026-10-14'),
        'baris' => collect([$absensi]),
        'hitungan' => collect(['sakit' => 1]),
    ]);

    $view->assertSee('Sakit: 1')->assertSee('Hadir: 0')->assertSee('Total: 1 catatan')
        ->assertSee('13/10/2026 sampai 14/10/2026')->assertSee('Anak Uji')
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});
