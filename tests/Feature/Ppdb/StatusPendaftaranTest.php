<?php

use App\Models\Pendaftar;
use App\Models\PpdbPeriode;
use App\Models\TahunAjaran;

beforeEach(function () {
    $tahun = TahunAjaran::create(['nama' => '2026/2027']);
    PpdbPeriode::create([
        'tahun_ajaran_id' => $tahun->id,
        'nama' => 'Gelombang 1',
        'tanggal_mulai' => now()->subDay()->toDateString(),
        'tanggal_selesai' => now()->addMonth()->toDateString(),
        'kuota' => 140,
        'kuota_zonasi' => 2,
        'kuota_afirmasi' => 21,
        'kuota_pindah' => 7,
        'usia_minimal_tahun' => 6,
    ]);
});

function buatTerverifikasi(array $extra = []): Pendaftar
{
    $nomor = Pendaftar::count() + 1;

    return Pendaftar::create([
        'periode_id' => PpdbPeriode::first()->id,
        'no_registrasi' => 'PPDB-2026-SD01-'.str_pad((string) $nomor, 4, '0', STR_PAD_LEFT),
        'jalur' => 'zonasi',
        'nama' => 'Anak Uji',
        'nik' => '317405121219'.str_pad((string) $nomor, 4, '0', STR_PAD_LEFT),
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '2019-05-12',
        'jk' => 'L',
        'agama' => 'Islam',
        'alamat' => 'Jl. Uji',
        'ortu_nama' => 'Ortu Uji',
        'ortu_kontak' => '0812',
        'status' => Pendaftar::STATUS_TERVERIFIKASI,
        ...$extra,
    ]);
}

test('formulir cek status bisa dibuka publik', function () {
    $this->get('/ppdb/status')->assertOk()->assertSee('Cek Status');
});

test('hasil ditemukan dengan nomor dan tanggal lahir benar', function () {
    $p = buatTerverifikasi();

    $response = $this->post('/ppdb/status', [
        'no_registrasi' => $p->no_registrasi,
        'tanggal_lahir' => '2019-05-12',
    ]);

    $response->assertOk()
        ->assertSee($p->nama)
        ->assertSee($p->no_registrasi)
        ->assertSee('Diverifikasi');
});

test('kombinasi salah memberi pesan tidak ditemukan', function () {
    $p = buatTerverifikasi();

    $response = $this->from('/ppdb/status')->post('/ppdb/status', [
        'no_registrasi' => $p->no_registrasi,
        'tanggal_lahir' => '2020-01-01',
    ]);

    $response->assertSessionHasErrors('no_registrasi');
});

test('draf tidak bisa dilacak', function () {
    Pendaftar::create([
        'periode_id' => PpdbPeriode::first()->id,
        'jalur' => 'zonasi',
        'nama' => 'Draf Saja',
        'nik' => '3174051212190099',
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '2019-05-12',
        'jk' => 'L',
        'agama' => 'Islam',
        'alamat' => 'Jl. Uji',
        'ortu_nama' => 'Ortu',
        'ortu_kontak' => '0812',
        'status' => Pendaftar::STATUS_DRAF,
    ]);

    $response = $this->from('/ppdb/status')->post('/ppdb/status', [
        'no_registrasi' => 'sembarang',
        'tanggal_lahir' => '2019-05-12',
    ]);

    $response->assertSessionHasErrors('no_registrasi');
});

test('status perlu perbaikan menampilkan catatan dan tautan unggah ulang', function () {
    $p = buatTerverifikasi([
        'status' => Pendaftar::STATUS_PERLU_PERBAIKAN,
        'verif_kk' => Pendaftar::VERIF_TIDAK_SESUAI,
        'verif_akta' => Pendaftar::VERIF_SESUAI,
        'verif_foto' => Pendaftar::VERIF_SESUAI,
        'catatan_kk' => 'Scan KK buram, unggah ulang.',
    ]);

    $response = $this->post('/ppdb/status', [
        'no_registrasi' => $p->no_registrasi,
        'tanggal_lahir' => '2019-05-12',
    ]);

    $response->assertOk()
        ->assertSee('Berkas Perlu Diperbaiki')
        ->assertSee('Scan KK buram, unggah ulang.')
        ->assertSee(route('ppdb.perbaikan'), false);
});

test('peringkat dihitung dari usia lalu jarak', function () {
    buatTerverifikasi(['tanggal_lahir' => '2018-01-01', 'jarak_meter' => 5000]);
    $tengah = buatTerverifikasi(['tanggal_lahir' => '2019-05-12', 'jarak_meter' => 800]);
    buatTerverifikasi(['tanggal_lahir' => '2019-05-12', 'jarak_meter' => 2000]);

    $response = $this->post('/ppdb/status', [
        'no_registrasi' => $tengah->no_registrasi,
        'tanggal_lahir' => '2019-05-12',
    ]);

    $response->assertOk()->assertSee('Urutan 2');
});
