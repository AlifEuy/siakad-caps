<?php

use App\Models\Pendaftar;
use App\Models\PpdbPeriode;
use App\Models\TahunAjaran;

test('pencarian PPDB yang tidak ditemukan kembali ke formulir tanpa error server', function () {
    $this->from('/ppdb/status')->post('/ppdb/status', ['no_registrasi' => 'TIDAK-ADA', 'tanggal_lahir' => '2019-01-01'])
        ->assertRedirect('/ppdb/status')->assertSessionHasErrors('no_registrasi');
});

test('nomor pendaftaran unik lintas gelombang dalam tahun yang sama', function () {
    $this->travelTo('2026-05-01 09:00:00');
    $tahun = TahunAjaran::create(['nama' => '2026/2027', 'semester' => 'ganjil']);
    $data = ['tahun_ajaran_id' => $tahun->id, 'tanggal_mulai' => '2026-04-01', 'tanggal_selesai' => '2026-06-30', 'kuota' => 30, 'kuota_zonasi' => 30, 'kuota_afirmasi' => 0, 'kuota_pindah' => 0, 'usia_minimal_tahun' => 6];
    $lama = PpdbPeriode::create($data + ['nama' => 'Gelombang 1', 'ditutup_pada' => now()]);
    $baru = PpdbPeriode::create($data + ['nama' => 'Gelombang 2']);
    $anak = ['jalur' => 'zonasi', 'nama' => 'Pendaftar Regresi', 'tempat_lahir' => 'Probolinggo', 'tanggal_lahir' => '2019-01-01', 'jk' => 'L', 'agama' => 'Islam', 'alamat' => 'Alamat Uji', 'ortu_nama' => 'Orang Tua Uji', 'ortu_kontak' => '0800000000', 'dok_kk' => 'uji/kk.pdf', 'dok_akta' => 'uji/akta.pdf', 'dok_foto' => 'uji/foto.webp'];
    Pendaftar::create($anak + ['periode_id' => $lama->id, 'nik' => '0000000000000001', 'no_registrasi' => 'PPDB-2026-SD01-0001', 'status' => Pendaftar::STATUS_MENUNGGU]);
    $draf = Pendaftar::create($anak + ['periode_id' => $baru->id, 'nik' => '0000000000000002']);

    $this->withSession(['ppdb_draf_id' => $draf->id])->post('/ppdb/daftar/kirim')
        ->assertRedirect('/ppdb/sukses/'.$draf->id)->assertSessionHasNoErrors();

    $this->assertDatabaseHas('ppdb_pendaftar', ['id' => $draf->id, 'no_registrasi' => 'PPDB-2026-SD01-0002', 'status' => Pendaftar::STATUS_MENUNGGU]);
});
