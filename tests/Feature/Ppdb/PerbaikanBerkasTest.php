<?php

use App\Models\Pendaftar;
use App\Models\PpdbPeriode;
use App\Models\TahunAjaran;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $tahun = TahunAjaran::create(['nama' => '2026/2027']);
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

function buatPerluPerbaikan(array $extra = []): Pendaftar
{
    $nomor = Pendaftar::count() + 1;

    return Pendaftar::create([
        'periode_id' => PpdbPeriode::first()->id,
        'no_registrasi' => 'PPDB-2026-SD01-'.str_pad((string) $nomor, 4, '0', STR_PAD_LEFT),
        'jalur' => 'zonasi',
        'nama' => 'Anak Perbaikan',
        'nik' => '317405121219'.str_pad((string) $nomor, 4, '0', STR_PAD_LEFT),
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '2019-05-12',
        'jk' => 'L',
        'agama' => 'Islam',
        'alamat' => 'Jl. Uji',
        'ortu_nama' => 'Ortu Uji',
        'ortu_kontak' => '0812',
        'dok_kk' => 'ppdb/uji/kk-lama.pdf',
        'dok_akta' => 'ppdb/uji/akta.pdf',
        'dok_foto' => 'ppdb/uji/foto.webp',
        'verif_kk' => Pendaftar::VERIF_TIDAK_SESUAI,
        'verif_akta' => Pendaftar::VERIF_SESUAI,
        'verif_foto' => Pendaftar::VERIF_SESUAI,
        'catatan_kk' => 'Bagian nomor KK terpotong.',
        'status' => Pendaftar::STATUS_PERLU_PERBAIKAN,
        ...$extra,
    ]);
}

test('form perbaikan bisa dibuka publik', function () {
    $this->get('/ppdb/perbaikan')->assertOk()->assertSee('Perbaiki Berkas');
});

test('identitas salah tidak membuka sesi perbaikan', function () {
    buatPerluPerbaikan();

    $response = $this->from('/ppdb/perbaikan')->post('/ppdb/perbaikan', [
        'nik' => '3174051212199999',
        'tanggal_lahir' => '2019-05-12',
    ]);

    $response->assertSessionHasErrors('nik');
    expect(session('ppdb_perbaikan_id'))->toBeNull();
});

test('hanya berkas yang ditolak yang diunggah ulang', function () {
    Storage::disk('public')->put('ppdb/uji/kk-lama.pdf', 'kk-lama');
    Storage::disk('public')->put('ppdb/uji/akta.pdf', 'akta-lama');
    Storage::disk('public')->put('ppdb/uji/foto.webp', 'foto-lama');

    $p = buatPerluPerbaikan();

    $this->post('/ppdb/perbaikan', [
        'nik' => $p->nik,
        'tanggal_lahir' => '2019-05-12',
    ])->assertRedirect(route('ppdb.perbaikan.berkas'));

    $this->get(route('ppdb.perbaikan.berkas'))->assertOk()->assertSee('Kartu Keluarga');

    $response = $this->post(route('ppdb.perbaikan.simpan'), [
        'dok_kk' => UploadedFile::fake()->create('kk-baru.pdf', 100, 'application/pdf'),
    ]);

    $response->assertRedirect(route('ppdb.status'))->assertSessionHasNoErrors();

    $p->refresh();

    expect($p->status)->toBe(Pendaftar::STATUS_MENUNGGU)
        ->and($p->verif_kk)->toBe(Pendaftar::VERIF_MENUNGGU)
        ->and($p->catatan_kk)->toBeNull()
        ->and($p->verif_akta)->toBe(Pendaftar::VERIF_SESUAI)
        ->and($p->dok_akta)->toBe('ppdb/uji/akta.pdf')
        ->and($p->dok_kk)->not->toBe('ppdb/uji/kk-lama.pdf');

    Storage::disk('public')->assertMissing('ppdb/uji/kk-lama.pdf');
    Storage::disk('public')->assertExists($p->dok_kk);
});

test('unggah perbaikan wajib mengisi berkas yang ditolak', function () {
    $p = buatPerluPerbaikan();

    $response = $this->withSession([
        'ppdb_perbaikan_id' => $p->id,
        'ppdb_perbaikan_pada' => now()->timestamp,
    ])
        ->from(route('ppdb.perbaikan.berkas'))
        ->post(route('ppdb.perbaikan.simpan'), []);

    $response->assertSessionHasErrors('dok_kk');
    expect($p->refresh()->status)->toBe(Pendaftar::STATUS_PERLU_PERBAIKAN);
});

test('halaman unggah perbaikan butuh sesi yang valid', function () {
    $this->get(route('ppdb.perbaikan.berkas'))->assertForbidden();
});
