<?php

use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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
});

function berkasXlsx(array $baris): UploadedFile
{
    $sheet = new Spreadsheet;
    $aktif = $sheet->getActiveSheet();
    $aktif->fromArray([
        ['nis', 'nisn', 'nama', 'jk', 'tanggal_lahir', 'alamat', 'rombel', 'ortu_username', 'ortu_nama'],
        ...$baris,
    ]);

    $path = tempnam(sys_get_temp_dir(), 'siswa').'.xlsx';
    (new Xlsx($sheet))->save($path);

    return new UploadedFile($path, 'siswa.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
}

test('impor membuat siswa plus akun ortu dan NIS otomatis', function () {
    $ortu = User::factory()->create(['role' => 'orang_tua', 'username' => 'ortu.lama']);

    $response = $this->actingAs($this->admin)->post('/admin/siswa/impor', [
        'berkas' => berkasXlsx([
            ['', '1234567890', 'Anak Satu', 'L', '2018-05-01', '', '4A', 'ortu.lama', ''],
            ['999', '', 'Anak Dua', 'P', '2018-06-01', '', '4A', '', 'Ortu Baru'],
        ]),
    ]);

    $response->assertSessionHasNoErrors()->assertSessionHas('hasil_impor');

    expect(Siswa::count())->toBe(2)
        ->and(Siswa::where('nama', 'Anak Satu')->first()->ortu_user_id)->toBe($ortu->id)
        ->and(Siswa::where('nis', '999')->first()->ortu_user_id)->not->toBe($ortu->id);

    $satu = Siswa::where('nama', 'Anak Satu')->first();

    expect($satu->nis)->toStartWith('2026');

    $baru = User::where('username', '!=', 'ortu.lama')->where('role', 'orang_tua')->first();

    expect($baru)->not->toBeNull()
        ->and(Siswa::where('nama', 'Anak Dua')->first()->ortu_user_id)->toBe($baru->id);
});

test('baris gagal dilaporkan tanpa membatalkan yang berhasil', function () {
    $response = $this->actingAs($this->admin)->post('/admin/siswa/impor', [
        'berkas' => berkasXlsx([
            ['', '', 'Anak Baik', 'L', '2018-05-01', '', '4A', '', ''],
            ['', '', 'Anak Rusak', 'X', '2018-05-01', '', '9Z', '', ''],
        ]),
    ]);

    $response->assertSessionHasNoErrors()->assertSessionHas('hasil_impor');

    expect(Siswa::count())->toBe(1);

    $hasil = session('hasil_impor');

    expect($hasil['dibuat'])->toBe(1)
        ->and($hasil['gagal'])->toHaveCount(1)
        ->and($hasil['gagal'][0]['baris'])->toBe(3);
});

test('template bisa diunduh dan non-admin ditolak', function () {
    $this->actingAs($this->admin)->get('/admin/siswa/impor')
        ->assertOk()
        ->assertSee('Impor Siswa')
        ->assertSee('template XLSX');
    $this->actingAs($this->admin)->get('/admin/siswa/contoh')
        ->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $this->actingAs($guru)->get('/admin/siswa/impor')->assertForbidden();
    $this->actingAs($guru)->post('/admin/siswa/impor', [])->assertForbidden();
});

test('kredensial bisa diunduh dan riwayat tercatat', function () {
    $this->actingAs($this->admin)->post('/admin/siswa/impor', [
        'berkas' => berkasXlsx([
            ['', '', 'Anak Unduh', 'L', '2018-05-01', '', '4A', '', 'Ortu Unduh'],
        ]),
    ])->assertSessionHasNoErrors();

    $this->actingAs($this->admin)->get('/admin/siswa/kredensial')
        ->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');

    // Kunjungi ulang halaman impor lalu unduh: sesi dipertahankan.
    $this->actingAs($this->admin)->get('/admin/siswa/impor')->assertOk();

    $this->actingAs($this->admin)->get('/admin/siswa/kredensial')->assertOk();

    $this->actingAs($this->admin)->get('/admin/siswa/impor')
        ->assertOk()
        ->assertSee('Riwayat impor');
});
