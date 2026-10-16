<?php

use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tp;
use App\Models\User;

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
    $wali2 = User::factory()->create(['role' => 'guru_kelas']);
    $this->guruPai = User::factory()->create(['role' => 'guru_mapel']);
    $this->rombel = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4A',
        'wali_user_id' => $this->wali->id,
    ]);
    $this->rombelB = Rombel::create([
        'tahun_ajaran_id' => $tahun->id,
        'tingkat' => 4,
        'nama' => '4B',
        'wali_user_id' => $wali2->id,
    ]);
    $this->siswa = Siswa::create([
        'nis' => '001',
        'nisn' => '1234567890',
        'nama' => 'Anak Uji',
        'jk' => 'L',
        'tanggal_lahir' => '2018-05-01',
        'rombel_id' => $this->rombel->id,
    ]);
    $mtk = Mapel::create(['kode' => 'MTK', 'nama' => 'Matematika', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
    $pai = Mapel::create(['kode' => 'PAI', 'nama' => 'Pendidikan Agama Islam', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
    $this->tp = Tp::create([
        'mapel_id' => $mtk->id,
        'fase' => 'B',
        'urutan' => 1,
        'kompetensi' => 'Perkalian',
    ]);
    $this->tp->kktp()->create([
        'ambang' => 70,
        'perlu_bimbingan' => 'Perlu bimbingan intensif',
        'cukup' => 'Cukup dengan bantuan',
        'baik' => 'Baik dan mandiri',
        'sangat_baik' => 'Sangat baik dan teliti',
    ]);
    $this->tpPai = Tp::create([
        'mapel_id' => $pai->id,
        'fase' => 'B',
        'urutan' => 1,
        'kompetensi' => 'Hafalan doa',
    ]);
    $this->tpPai->kktp()->create([
        'ambang' => 70,
        'perlu_bimbingan' => 'Perlu bimbingan intensif',
        'cukup' => 'Cukup dengan bantuan',
        'baik' => 'Baik dan mandiri',
        'sangat_baik' => 'Sangat baik dan teliti',
    ]);

    $dasarJadwal = [
        'tahun_ajaran_id' => $tahun->id,
        'hari' => 'senin',
        'jam_mulai' => '07:00',
        'jam_selesai' => '07:35',
        'jenis' => 'mapel',
    ];
    // Wali mengajar MTK di 4A; PAI 4A diampu guru mapel khusus.
    Jadwal::create([...$dasarJadwal, 'rombel_id' => $this->rombel->id, 'mapel_id' => $mtk->id, 'pengajar_user_id' => $this->wali->id]);
    Jadwal::create([...$dasarJadwal, 'rombel_id' => $this->rombel->id, 'mapel_id' => $pai->id, 'pengajar_user_id' => $this->guruPai->id, 'jam_mulai' => '07:35', 'jam_selesai' => '08:10']);
    Jadwal::create([...$dasarJadwal, 'rombel_id' => $this->rombelB->id, 'mapel_id' => $mtk->id, 'pengajar_user_id' => $this->wali->id, 'jam_mulai' => '08:10', 'jam_selesai' => '08:45']);
});

function paketNilai(array $extra = []): array
{
    $tp = Tp::whereHas('mapel', fn ($q) => $q->where('kode', 'MTK'))->first();
    $siswa = Siswa::first();

    return [
        'tp_id' => $tp->id,
        'rombel_id' => Rombel::where('nama', '4A')->first()->id,
        'nilai' => [
            $siswa->id => ['formatif' => 65, 'sumatif' => 80, 'deskripsi' => null],
        ],
        ...$extra,
    ];
}

function paketNilaiPai(int $rombelId): array
{
    $tp = Tp::whereHas('mapel', fn ($q) => $q->where('kode', 'PAI'))->first();

    return [
        'tp_id' => $tp->id,
        'rombel_id' => $rombelId,
        'nilai' => [
            Siswa::first()->id => ['formatif' => 70, 'sumatif' => 85, 'deskripsi' => null],
        ],
    ];
}

test('wali menyimpan nilai mapel yang diajarnya', function () {
    $response = $this->actingAs($this->wali)->post('/guru/nilai', paketNilai());

    $response->assertSessionHasNoErrors();

    $nilai = Nilai::first();

    expect($nilai->formatif)->toBe(65)
        ->and($nilai->akhir())->toBe(80)
        ->and($nilai->tuntas(70))->toBeTrue();
});

test('formatif tidak mengubah nilai akhir', function () {
    $this->actingAs($this->wali)->post('/guru/nilai', paketNilai());
    $this->actingAs($this->wali)->post('/guru/nilai', paketNilai([
        'nilai' => [Siswa::first()->id => ['formatif' => 100, 'sumatif' => 80, 'deskripsi' => null]],
    ]));

    expect(Nilai::first()->akhir())->toBe(80);
});

test('kunci nilai memblokir guru, admin tetap bisa memantau', function () {
    TahunAjaran::aktif()->update(['kunci_nilai' => now()->subDay()->toDateString()]);

    $this->actingAs($this->wali)
        ->post('/guru/nilai', paketNilai())
        ->assertSessionHasErrors('kunci');

    $this->actingAs($this->admin)->get('/admin/nilai')->assertOk();
});

test('deskripsi terisi otomatis dari rubrik', function () {
    $this->actingAs($this->wali)->post('/guru/nilai', paketNilai());

    expect(Nilai::first()->deskripsi)->toContain('mandiri');
});

test('deskripsi otomatis ikut berubah saat sumatif diubah', function () {
    $this->actingAs($this->wali)->post('/guru/nilai', paketNilai());

    expect(Nilai::first()->deskripsi)->toContain('mandiri');

    // Sumatif diubah dari 80 (Baik) ke 20 (Perlu Bimbingan),
    // deskripsi lama yang masih berupa hasil otomatis harus ikut update.
    $this->actingAs($this->wali)->post('/guru/nilai', paketNilai([
        'nilai' => [Siswa::first()->id => ['formatif' => 65, 'sumatif' => 20, 'deskripsi' => Nilai::first()->deskripsi]],
    ]));

    expect(Nilai::first()->deskripsi)->toContain('intensif');
});

test('deskripsi manual tidak ditimpa otomatis', function () {
    $this->actingAs($this->wali)->post('/guru/nilai', paketNilai([
        'nilai' => [Siswa::first()->id => ['formatif' => 65, 'sumatif' => 20, 'deskripsi' => 'Catatan khusus wali']],
    ]));

    expect(Nilai::first()->deskripsi)->toBe('Catatan khusus wali');
});

test('wali tidak bisa input mapel guru khusus', function () {
    $this->actingAs($this->wali)
        ->post('/guru/nilai', paketNilaiPai(Rombel::where('nama', '4A')->first()->id))
        ->assertForbidden();

    expect(Nilai::count())->toBe(0);
});

test('guru mapel terbatas di rombel ajarnya', function () {
    $rombelA = Rombel::where('nama', '4A')->first()->id;
    $rombelB = Rombel::where('nama', '4B')->first()->id;

    $this->actingAs($this->guruPai)->post('/guru/nilai', paketNilaiPai($rombelA))->assertSessionHasNoErrors();
    $this->actingAs($this->guruPai)->post('/guru/nilai', paketNilaiPai($rombelB))->assertForbidden();

    expect(Nilai::count())->toBe(1);
});

test('wali cadangan boleh input mapel tanpa pengajar', function () {
    $indo = Mapel::create(['kode' => 'BIND', 'nama' => 'Bahasa Indonesia', 'tingkat_dari' => 1, 'tingkat_sampai' => 6]);
    $tp = Tp::create(['mapel_id' => $indo->id, 'fase' => 'B', 'urutan' => 1, 'kompetensi' => 'Membaca']);
    $tp->kktp()->create([
        'ambang' => 70,
        'perlu_bimbingan' => 'Perlu bimbingan intensif',
        'cukup' => 'Cukup dengan bantuan',
        'baik' => 'Baik dan mandiri',
        'sangat_baik' => 'Sangat baik dan teliti',
    ]);

    $this->actingAs($this->wali)->post('/guru/nilai', [
        'tp_id' => $tp->id,
        'rombel_id' => Rombel::where('nama', '4A')->first()->id,
        'nilai' => [Siswa::first()->id => ['formatif' => 70, 'sumatif' => 75, 'deskripsi' => null]],
    ])->assertSessionHasNoErrors();

    expect(Nilai::count())->toBe(1);
});

test('admin tidak bisa input nilai', function () {
    $this->actingAs($this->admin)->post('/admin/nilai', paketNilai())->assertStatus(405);
});

test('halaman index dan tabel ajax terender sesuai peran', function () {
    $this->actingAs($this->admin)->get('/admin/nilai')
        ->assertOk()
        ->assertSee('Rincian Nilai');

    $this->actingAs($this->admin)->get('/admin/nilai/tabel?mapel_id='.Mapel::where('kode', 'MTK')->first()->id.'&rombel_id='.Rombel::where('nama', '4A')->first()->id.'&tp_id='.Tp::whereHas('mapel', fn ($q) => $q->where('kode', 'MTK'))->first()->id)
        ->assertOk()
        ->assertSee('Anak Uji');

    $this->actingAs($this->admin)->get('/admin/nilai/tabel?tab=leger&mapel_id='.Mapel::where('kode', 'MTK')->first()->id.'&rombel_id='.Rombel::where('nama', '4A')->first()->id)
        ->assertOk()
        ->assertSee('TP 1');

    $this->actingAs($this->wali)->get('/guru/nilai')
        ->assertOk()
        ->assertSee('Matematika')
        ->assertDontSee('Pendidikan Agama Islam');
});

test('guru tanpa jadwal melihat pesan penugasan', function () {
    $guruBaru = User::factory()->create(['role' => 'guru_mapel']);

    $this->actingAs($guruBaru)->get('/guru/nilai')
        ->assertOk()
        ->assertSee('Belum ada jadwal mengajar');
});

test('guru bisa menginput, ortu ditolak', function () {
    $ortu = User::factory()->create(['role' => 'orang_tua']);

    $this->actingAs($this->wali)->post('/guru/nilai', paketNilai())->assertSessionHasNoErrors();
    $this->actingAs($ortu)->get('/guru/nilai')->assertForbidden();
    $this->actingAs($ortu)->get('/admin/nilai')->assertForbidden();
});

test('opsi TP hanya untuk mapel ampu', function () {
    $mtk = Mapel::where('kode', 'MTK')->first()->id;
    $pai = Mapel::where('kode', 'PAI')->first()->id;

    $this->actingAs($this->wali)->get('/guru/nilai/tp-options?mapel_id='.$mtk)
        ->assertOk()
        ->assertSee('Fase B');

    $this->actingAs($this->wali)->get('/guru/nilai/tp-options?mapel_id='.$pai)
        ->assertOk()
        ->assertDontSee('Fase B');
});

test('nilai ganjil dan genap tersimpan terpisah', function () {
    $ganjilId = TahunAjaran::aktif()->id;
    $this->actingAs($this->wali)->post('/guru/nilai', paketNilai())->assertSessionHasNoErrors();

    $genap = TahunAjaran::create([
        'nama' => '2026/2027',
        'semester' => 'genap',
        'tanggal_mulai' => '2027-01-01',
        'tanggal_selesai' => '2027-06-30',
    ]);
    TahunAjaran::switchActiveTo($genap);

    $this->actingAs($this->wali)->post('/guru/nilai', paketNilai([
        'nilai' => [Siswa::first()->id => ['formatif' => 70, 'sumatif' => 70, 'deskripsi' => null]],
    ]))->assertSessionHasNoErrors();

    expect(Nilai::count())->toBe(2)
        ->and(Nilai::where('tahun_ajaran_id', $ganjilId)->first()->sumatif)->toBe(80)
        ->and(Nilai::where('tahun_ajaran_id', $genap->id)->first()->sumatif)->toBe(70);
});
