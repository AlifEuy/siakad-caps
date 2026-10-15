<?php

use App\Models\Pengaturan;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('admin bisa menyimpan pengaturan sekolah', function () {
    $response = $this->actingAs($this->admin)->put('/admin/pengaturan', [
        'nama_sekolah' => 'SD Negeri 01 Harapan Bangsa',
        'npsn' => '20104521',
        'alamat' => 'Jl. Harapan Merdeka No. 12',
        'kepala_sekolah' => 'Dra. Hj. Nurhayati',
        'hari_libur' => 'minggu',
        'jam_masuk' => '07:00',
        'jam_pulang' => '13:00',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/pengaturan');

    expect(Pengaturan::current()->nama_sekolah)->toBe('SD Negeri 01 Harapan Bangsa')
        ->and(Pengaturan::current()->hari_libur)->toBe('minggu');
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
