<?php

use App\Models\Absensi;
use App\Models\HariLibur;
use App\Models\Pengaturan;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Support\Carbon;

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
    Pengaturan::current()->update(['hari_libur' => 'minggu', 'jam_pulang' => '23:00']);
});

afterEach(function () {
    Carbon::setTestNow();
});

test('admin bisa CRUD satu tanggal libur', function () {
    $this->actingAs($this->admin)->post('/admin/hari-libur', [
        'keterangan' => 'Maulid Nabi',
        'tanggal' => '2026-09-05',
    ])->assertSessionHasNoErrors();

    $row = HariLibur::first();
    expect($row->keterangan)->toBe('Maulid Nabi');

    $this->actingAs($this->admin)->put("/admin/hari-libur/{$row->id}", [
        'keterangan' => 'Maulid Nabi SAW',
        'tanggal' => '2026-09-05',
    ])->assertSessionHasNoErrors();

    expect($row->refresh()->keterangan)->toBe('Maulid Nabi SAW');

    $this->actingAs($this->admin)->delete("/admin/hari-libur/{$row->id}")->assertRedirect();

    expect(HariLibur::count())->toBe(0);
});

test('rentang multi-hari tersimpan sekaligus dan tumpang-tindih dilewati', function () {
    HariLibur::create(['tanggal' => '2026-12-16', 'keterangan' => 'Sudah ada']);

    $this->actingAs($this->admin)->post('/admin/hari-libur', [
        'keterangan' => 'Classmeeting',
        'tanggal' => '2026-12-15',
        'tanggal_selesai' => '2026-12-17',
    ])->assertSessionHasNoErrors();

    expect(HariLibur::count())->toBe(3)
        ->and(HariLibur::where('keterangan', 'Classmeeting')->count())->toBe(2);
});

test('tanggal ganda dan rentang terbalik ditolak', function () {
    HariLibur::create(['tanggal' => '2026-09-05', 'keterangan' => 'Maulid Nabi']);

    $this->actingAs($this->admin)->from('/admin/hari-libur/create')->post('/admin/hari-libur', [
        'keterangan' => 'Duplikat',
        'tanggal' => '2026-09-05',
    ])->assertSessionHasErrors('tanggal');

    $this->actingAs($this->admin)->from('/admin/hari-libur/create')->post('/admin/hari-libur', [
        'keterangan' => 'Terbalik',
        'tanggal' => '2026-12-17',
        'tanggal_selesai' => '2026-12-15',
    ])->assertSessionHasErrors('tanggal_selesai');

    expect(HariLibur::count())->toBe(1);
});

test('tanggal libur memblokir presensi', function () {
    HariLibur::create(['tanggal' => '2026-10-14', 'keterangan' => 'Cuti bersama']);

    $this->actingAs($this->wali)->post('/guru/absensi', [
        'rombel_id' => $this->rombel->id,
        'tanggal' => '2026-10-14',
        'presensi' => [$this->siswa->id => ['status' => 'hadir', 'catatan' => null]],
    ])->assertSessionHasErrors('tanggal');

    expect(Absensi::count())->toBe(0);

    $this->actingAs($this->wali)->get('/guru/absensi?rombel_id='.$this->rombel->id.'&tanggal=2026-10-14')
        ->assertOk()
        ->assertSee('Hari libur');
});

test('halaman master memakai datatables dan guru ditolak', function () {
    $this->actingAs($this->admin)->get('/admin/hari-libur')
        ->assertOk()
        ->assertSee("initTabelData('#tabel-hari-libur'", false);

    $this->actingAs($this->wali)->get('/admin/hari-libur')->assertForbidden();
    $this->actingAs($this->wali)->post('/admin/hari-libur', [])->assertForbidden();
});
