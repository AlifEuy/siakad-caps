<?php

use App\Models\Pendaftar;
use App\Models\PpdbPeriode;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $tahun = TahunAjaran::create(['nama' => '2026/2027']);
    $this->periode = PpdbPeriode::create([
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
    $wali = User::factory()->create(['role' => 'guru_kelas']);
    $this->rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 1,
        'nama' => '1A',
        'wali_user_id' => $wali->id,
        'kapasitas' => 28,
    ]);
});

function buatMenunggu(array $extra = []): Pendaftar
{
    $nomor = Pendaftar::count() + 1;

    return Pendaftar::create([
        'periode_id' => PpdbPeriode::first()->id,
        'no_registrasi' => 'PPDB-2026-SD01-'.str_pad((string) $nomor, 4, '0', STR_PAD_LEFT),
        'jalur' => 'zonasi',
        'nama' => 'Calon Uji',
        'nik' => '317405121219'.str_pad((string) $nomor, 4, '0', STR_PAD_LEFT),
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '2019-05-12',
        'jk' => 'L',
        'agama' => 'Islam',
        'alamat' => 'Jl. Uji',
        'ortu_nama' => 'Ortu Uji',
        'ortu_kontak' => '0812',
        'dok_kk' => 'ppdb/uji/kk.pdf',
        'dok_akta' => 'ppdb/uji/akta.pdf',
        'dok_foto' => 'ppdb/uji/foto.webp',
        'status' => Pendaftar::STATUS_MENUNGGU,
        ...$extra,
    ]);
}

test('admin bisa verifikasi terima dan tolak', function () {
    $p = buatMenunggu([
        'verif_kk' => Pendaftar::VERIF_SESUAI,
        'verif_akta' => Pendaftar::VERIF_SESUAI,
        'verif_foto' => Pendaftar::VERIF_SESUAI,
    ]);

    $this->actingAs($this->admin)->patch("/admin/ppdb-pendaftar/{$p->id}/verifikasi", ['hasil' => 'terverifikasi'])
        ->assertSessionHasNoErrors();
    expect($p->refresh()->status)->toBe('terverifikasi');

    $q = buatMenunggu();
    $tolak = $this->actingAs($this->admin)->from("/admin/ppdb-pendaftar/{$q->id}")->patch("/admin/ppdb-pendaftar/{$q->id}/verifikasi", ['hasil' => 'ditolak']);
    $tolak->assertSessionHasErrors('catatan_verifikasi');

    $this->actingAs($this->admin)->patch("/admin/ppdb-pendaftar/{$q->id}/verifikasi", [
        'hasil' => 'ditolak',
        'catatan_verifikasi' => 'KK tidak terbaca.',
    ]);
    expect($q->refresh()->status)->toBe('ditolak');
});

test('admin bisa melihat berkas dan menyimpan status per berkas', function () {
    Storage::fake('public');
    Storage::disk('public')->put('ppdb/uji/kk.pdf', 'isi-kk');

    $p = buatMenunggu(['dok_kk' => 'ppdb/uji/kk.pdf']);

    $responseBerkas = $this->actingAs($this->admin)->get("/admin/ppdb-pendaftar/{$p->id}/berkas/kk");

    $responseBerkas->assertOk();
    expect($responseBerkas->streamedContent())->toBe('isi-kk');

    $response = $this->actingAs($this->admin)->patch("/admin/ppdb-pendaftar/{$p->id}/berkas", [
        'verif' => [
            'kk' => Pendaftar::VERIF_TIDAK_SESUAI,
            'akta' => Pendaftar::VERIF_SESUAI,
            'foto' => Pendaftar::VERIF_SESUAI,
        ],
        'catatan' => [
            'kk' => 'Foto KK buram.',
        ],
    ]);

    $response->assertSessionHasNoErrors();

    $p->refresh();
    expect($p->verif_kk)->toBe(Pendaftar::VERIF_TIDAK_SESUAI)
        ->and($p->catatan_kk)->toBe('Foto KK buram.')
        ->and($p->verif_akta)->toBe(Pendaftar::VERIF_SESUAI)
        ->and($p->status)->toBe(Pendaftar::STATUS_PERLU_PERBAIKAN);
});

test('catatan wajib saat berkas ditandai tidak sesuai', function () {
    $p = buatMenunggu();

    $response = $this->actingAs($this->admin)->from("/admin/ppdb-pendaftar/{$p->id}")
        ->patch("/admin/ppdb-pendaftar/{$p->id}/berkas", [
            'verif' => [
                'kk' => Pendaftar::VERIF_TIDAK_SESUAI,
                'akta' => Pendaftar::VERIF_SESUAI,
                'foto' => Pendaftar::VERIF_SESUAI,
            ],
        ]);

    $response->assertSessionHasErrors('catatan.kk');
    expect($p->refresh()->status)->toBe(Pendaftar::STATUS_MENUNGGU);
});

test('terima ditolak bila berkas belum semua sesuai', function () {
    $p = buatMenunggu();

    $response = $this->actingAs($this->admin)->from("/admin/ppdb-pendaftar/{$p->id}")
        ->patch("/admin/ppdb-pendaftar/{$p->id}/verifikasi", ['hasil' => 'terverifikasi']);

    $response->assertSessionHasErrors('hasil');
    expect($p->refresh()->status)->toBe(Pendaftar::STATUS_MENUNGGU);
});

test('minta perbaikan wajib ada berkas tidak sesuai', function () {
    $p = buatMenunggu();

    $response = $this->actingAs($this->admin)->from("/admin/ppdb-pendaftar/{$p->id}")
        ->patch("/admin/ppdb-pendaftar/{$p->id}/verifikasi", ['hasil' => 'perlu_perbaikan']);

    $response->assertSessionHasErrors('hasil');
    expect($p->refresh()->status)->toBe(Pendaftar::STATUS_MENUNGGU);
});

test('tamu tidak bisa melihat berkas pendaftar', function () {
    $p = buatMenunggu();

    $this->get("/admin/ppdb-pendaftar/{$p->id}/berkas/kk")->assertRedirect('/login');
});

test('pengumuman menentukan lolos dan cadangan per kuota jalur', function () {
    buatMenunggu(['tanggal_lahir' => '2018-01-01', 'status' => 'terverifikasi']);
    buatMenunggu(['tanggal_lahir' => '2019-01-01', 'status' => 'terverifikasi']);
    buatMenunggu(['tanggal_lahir' => '2020-01-01', 'status' => 'terverifikasi']);

    $this->actingAs($this->admin)->post('/admin/ppdb-periode/'.PpdbPeriode::first()->id.'/pengumuman');

    $status = Pendaftar::where('status', '!=', 'draf')->orderBy('tanggal_lahir')->pluck('status')->all();

    expect($status)->toBe(['lolos', 'lolos', 'cadangan']);
});

test('daftar ulang menerbitkan nis rombel dan akun ortu', function () {
    $p = buatMenunggu(['status' => 'terverifikasi']);
    $this->actingAs($this->admin)->post('/admin/ppdb-periode/'.PpdbPeriode::first()->id.'/pengumuman');
    expect($p->refresh()->status)->toBe('lolos');

    $response = $this->actingAs($this->admin)->post("/admin/ppdb-pendaftar/{$p->id}/daftar-ulang", [
        'rombel_id' => Rombel::first()->id,
    ]);

    $response->assertSessionHasNoErrors();
    $kredensial = session('kredensial');
    expect($kredensial['username'])->not->toBeEmpty()
        ->and($kredensial['password'])->not->toBeEmpty();

    $p->refresh();
    expect($p->status)->toBe('daftar_ulang')->and($p->siswa_id)->not->toBeNull();

    $siswa = Siswa::find($p->siswa_id);
    expect($siswa->nis)->toStartWith('2026')
        ->and($siswa->rombel_id)->toBe(Rombel::first()->id)
        ->and($siswa->ortu_user_id)->not->toBeNull()
        ->and($siswa->foto)->toBe($p->dok_foto);

    $this->post('/logout');
    $this->post('/login', ['login' => $kredensial['username'], 'password' => $kredensial['password']]);
    $this->assertAuthenticated();
});

test('daftar ulang ditolak bila bukan lolos atau rombel penuh', function () {
    $cadangan = buatMenunggu(['status' => 'cadangan']);

    $response = $this->actingAs($this->admin)->from("/admin/ppdb-pendaftar/{$cadangan->id}")->post("/admin/ppdb-pendaftar/{$cadangan->id}/daftar-ulang", [
        'rombel_id' => Rombel::first()->id,
    ]);

    $response->assertSessionHasErrors();

    $lolos = buatMenunggu(['status' => 'lolos']);
    Rombel::first()->update(['kapasitas' => 0]);

    $penuh = $this->actingAs($this->admin)->from("/admin/ppdb-pendaftar/{$lolos->id}")->post("/admin/ppdb-pendaftar/{$lolos->id}/daftar-ulang", [
        'rombel_id' => Rombel::first()->id,
    ]);

    $penuh->assertSessionHasErrors('rombel_id');
});

test('guru tidak bisa membuka pendaftar', function () {
    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $this->actingAs($guru)->get('/admin/ppdb-pendaftar')->assertForbidden();
});
