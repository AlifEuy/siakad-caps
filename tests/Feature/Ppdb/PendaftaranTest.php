<?php

use App\Models\Pendaftar;
use App\Models\Pengaturan;
use App\Models\PpdbPeriode;
use App\Models\TahunAjaran;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $tahun = TahunAjaran::create(['nama' => '2026/2027', 'aktif' => true]);
    $this->periode = PpdbPeriode::create([
        'tahun_ajaran_id' => $tahun->id,
        'nama' => 'Gelombang 1',
        'tanggal_mulai' => now()->subDay()->toDateString(),
        'tanggal_selesai' => now()->addMonth()->toDateString(),
        'kuota' => 140,
        'kuota_zonasi' => 98,
        'kuota_afirmasi' => 21,
        'kuota_pindah' => 7,
        'usia_minimal_tahun' => 6,
    ]);
});

function dataAnak(): array
{
    return [
        'nama' => 'Rayyan Alfatih Pratama',
        'nik' => '3174051212190001',
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '2019-05-12',
        'jk' => 'L',
        'agama' => 'Islam',
        'jalur' => 'zonasi',
        'jarak_meter' => 800,
        'alamat' => 'Jl. Harapan Merdeka No. 12',
    ];
}

test('formulir tampil saat periode dibuka', function () {
    $this->get('/ppdb/daftar')->assertOk()->assertSee('Data Anak');
});

test('formulir tertutup di luar periode', function () {
    $this->periode->update([
        'tanggal_mulai' => now()->subMonths(3)->toDateString(),
        'tanggal_selesai' => now()->subMonths(2)->toDateString(),
    ]);

    $this->get('/ppdb/daftar')->assertOk()->assertSee('ditutup');
    $this->post('/ppdb/daftar/1', dataAnak())->assertForbidden();
});

test('alur tiga langkah menyimpan draf lalu terkirim', function () {
    $r1 = $this->post('/ppdb/daftar/1', dataAnak());
    $r1->assertSessionHasNoErrors()->assertRedirect('/ppdb/daftar?langkah=2');

    $draf = Pendaftar::where('nik', '3174051212190001')->first();
    expect($draf->status)->toBe('draf');

    $r2 = $this->post('/ppdb/daftar/2', [
        'ortu_nama' => 'Bambang Pratama',
        'ortu_nik' => '3174051204850001',
        'ortu_pekerjaan' => 'Wiraswasta',
        'ortu_kontak' => '0812-3456-7890',
        'ortu_alamat' => 'Jl. Harapan Merdeka No. 12',
    ]);
    $r2->assertSessionHasNoErrors()->assertRedirect('/ppdb/daftar?langkah=3');

    $r3 = $this->post('/ppdb/daftar/3', [
        'dok_kk' => UploadedFile::fake()->create('kk.pdf', 100, 'application/pdf'),
        'dok_akta' => UploadedFile::fake()->create('akta.pdf', 100, 'application/pdf'),
        'dok_foto' => UploadedFile::fake()->image('foto.jpg'),
    ]);
    $r3->assertSessionHasNoErrors();

    $kirim = $this->post('/ppdb/daftar/kirim');
    $kirim->assertSessionHasNoErrors();

    $draf->refresh();
    expect($draf->status)->toBe('menunggu_verifikasi')
        ->and($draf->no_registrasi)->toStartWith('PPDB-2026-SD01-')
        ->and($draf->dok_foto)->toEndWith('.webp');

    Storage::disk('public')->assertExists($draf->dok_foto);

    [$lebarFoto, $tinggiFoto] = getimagesize(Storage::disk('public')->path($draf->dok_foto));
    expect(max($lebarFoto, $tinggiFoto))->toBeLessThanOrEqual(800);

    $this->get("/ppdb/sukses/{$draf->id}")->assertOk()->assertSee($draf->no_registrasi);
});

test('nik ganda dalam satu periode ditolak', function () {
    Pendaftar::create([...dataAnak(), 'periode_id' => $this->periode->id, 'tanggal_lahir' => '2019-05-12', 'ortu_nama' => 'Ortu Lama', 'ortu_kontak' => '0812']);

    $response = $this->from('/ppdb/daftar')->post('/ppdb/daftar/1', dataAnak());

    $response->assertSessionHasErrors('nik');
});

test('usia kurang dari minimal ditolak', function () {
    $response = $this->from('/ppdb/daftar')->post('/ppdb/daftar/1', [
        ...dataAnak(),
        'nik' => '3174051212190002',
        'tanggal_lahir' => '2021-05-12',
    ]);

    $response->assertSessionHasErrors('tanggal_lahir');
});

test('draf bisa dilanjutkan dengan nik dan tanggal lahir', function () {
    $this->post('/ppdb/daftar/1', dataAnak());
    $this->post('/logout');

    $response = $this->get('/ppdb/daftar?nik=3174051212190001&tanggal_lahir=2019-05-12');

    $response->assertRedirect('/ppdb/daftar?langkah=2');
});

test('bukti pendaftaran bisa diunduh pdf', function () {
    $this->post('/ppdb/daftar/1', dataAnak());
    $this->post('/ppdb/daftar/2', ['ortu_nama' => 'Bambang', 'ortu_kontak' => '0812']);
    $this->post('/ppdb/daftar/3', [
        'dok_kk' => UploadedFile::fake()->create('kk.pdf', 100, 'application/pdf'),
        'dok_akta' => UploadedFile::fake()->create('akta.pdf', 100, 'application/pdf'),
        'dok_foto' => UploadedFile::fake()->image('foto.jpg'),
    ]);
    $this->post('/ppdb/daftar/kirim');

    $draf = Pendaftar::where('nik', '3174051212190001')->first();

    $response = $this->get("/ppdb/bukti/{$draf->id}");

    $response->assertOk();
    expect($response->headers->get('content-type'))->toContain('application/pdf');
});

test('beranda menampilkan nama sekolah dari pengaturan', function () {
    Pengaturan::current()->update(['nama_sekolah' => 'SD Negeri Contoh Uji']);

    $this->get('/ppdb')->assertOk()->assertSee('SD Negeri Contoh Uji');
});

test('halaman publik memakai navigasi responsif tanpa bottom bar', function () {
    $this->get('/ppdb')
        ->assertOk()
        ->assertSee('Buka menu')
        ->assertSee('lg:max-w-6xl', false)
        ->assertDontSee('fixed bottom-0', false);
});
