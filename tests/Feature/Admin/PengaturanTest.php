<?php

use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('admin bisa menyimpan pengaturan sekolah', function () {
    $response = $this->actingAs($this->admin)->put('/admin/pengaturan', [
        'nama_sekolah' => 'SD Negeri 01 Harapan Bangsa',
        'npsn' => '20104521',
        'alamat' => 'Jl. Harapan Merdeka No. 12',
        'kepala_sekolah' => 'Dra. Hj. Nurhayati',
        'pemerintah' => 'Pemerintah Kabupaten Sleman',
        'dinas_pendidikan' => 'Dinas Pendidikan Kab. Sleman',
        'kota' => 'Sleman',
        'nip_kepala_sekolah' => '197012311994031001',
        'hari_libur' => 'minggu',
        'jam_masuk' => '07:00',
        'jam_pulang' => '13:00',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/pengaturan');

    expect(Pengaturan::current()->nama_sekolah)->toBe('SD Negeri 01 Harapan Bangsa')
        ->and(Pengaturan::current()->hari_libur)->toBe('minggu')
        ->and(Pengaturan::current()->pemerintah)->toBe('Pemerintah Kabupaten Sleman')
        ->and(Pengaturan::current()->dinas_pendidikan)->toBe('Dinas Pendidikan Kab. Sleman')
        ->and(Pengaturan::current()->kota)->toBe('Sleman')
        ->and(Pengaturan::current()->nip_kepala_sekolah)->toBe('197012311994031001');
});

test('logo selain png jpg atau webp ditolak', function () {
    $response = $this->actingAs($this->admin)->from('/admin/pengaturan')->put('/admin/pengaturan', [
        'nama_sekolah' => 'SD Negeri 01',
        'hari_libur' => 'minggu',
        'jam_masuk' => '07:00',
        'jam_pulang' => '13:00',
        'logo' => UploadedFile::fake()->create('logo.svg', 10, 'image/svg+xml'),
    ]);

    $response->assertSessionHasErrors('logo');
    expect(Pengaturan::current()->logo_path)->toBeNull();
});

test('logo png dikonversi ke webp maksimal 512 piksel', function () {
    $response = $this->actingAs($this->admin)->put('/admin/pengaturan', [
        'nama_sekolah' => 'SD Negeri 01',
        'hari_libur' => 'minggu',
        'jam_masuk' => '07:00',
        'jam_pulang' => '13:00',
        'logo' => UploadedFile::fake()->image('logo.png', 900, 600),
    ]);

    $response->assertSessionHasNoErrors();

    $path = Pengaturan::current()->logo_path;

    expect($path)->toEndWith('.webp');
    Storage::disk('public')->assertExists($path);

    [$lebar, $tinggi] = getimagesize(Storage::disk('public')->path($path));
    expect(max($lebar, $tinggi))->toBe(512);
});

test('jam pulang harus lebih sore dari jam masuk', function () {
    $response = $this->actingAs($this->admin)->from('/admin/pengaturan')->put('/admin/pengaturan', [
        'nama_sekolah' => 'SD Negeri 01',
        'hari_libur' => 'minggu',
        'jam_masuk' => '13:00',
        'jam_pulang' => '07:00',
    ]);

    $response->assertSessionHasErrors('jam_pulang');
});

test('hari libur dan npsn divalidasi', function () {
    $response = $this->actingAs($this->admin)->from('/admin/pengaturan')->put('/admin/pengaturan', [
        'nama_sekolah' => 'SD Negeri 01',
        'npsn' => 'bukan-angka',
        'hari_libur' => 'libur-dong',
        'jam_masuk' => '07:00',
        'jam_pulang' => '13:00',
    ]);

    $response->assertSessionHasErrors(['npsn', 'hari_libur']);
});

test('jam dalam format basis data tetap diterima saat disimpan ulang', function () {
    Pengaturan::current()->update(['jam_masuk' => '07:00', 'jam_pulang' => '13:00']);

    $response = $this->actingAs($this->admin)->put('/admin/pengaturan', [
        'nama_sekolah' => 'SD Negeri 01',
        'npsn' => '20104521',
        'alamat' => 'Jl. Harapan Merdeka No. 12',
        'hari_libur' => 'minggu',
        'jam_masuk' => '07:00:00',
        'jam_pulang' => '13:00:00',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/pengaturan');

    expect(Pengaturan::current()->jam_pulang)->toContain('13:00');
});
