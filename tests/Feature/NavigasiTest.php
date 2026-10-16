<?php

use App\Models\User;

test('sidebar berkelompok dengan beranda mandiri dan hamburger mobile', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $html = $this->actingAs($admin)->get('/dashboard')->getContent();

    expect($html)->toContain('Data Master')
        ->and($html)->toContain('Akun &amp; Pengaturan')
        ->and($html)->toContain('id="tombol-drawer"')
        ->and($html)->toContain('id="tombol-lipat"')
        ->and($html)->toContain('tanpa-scrollbar')
        ->and($html)->not->toContain('overflow-x-auto px-4 pb-3');
});

test('guru melihat grup ruang kelas tanpa menu wali', function () {
    $mapel = User::factory()->create(['role' => 'guru_mapel']);

    $html = $this->actingAs($mapel)->get('/dashboard')->getContent();

    expect($html)->toContain('Mengajar')
        ->and($html)->not->toContain('Ruang Kelas')
        ->and($html)->not->toContain('Kenaikan Kelas');
});

test('popup akun header ada dan form logout hanya di tempatnya', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $html = $this->actingAs($admin)->get('/dashboard')->getContent();

    expect($html)->toContain('id="menu-akun"')
        ->and($html)->toContain('Log Out')
        ->and(substr_count($html, '/logout'))->toBe(3);
});

test('toast sukses dan galat tampil dari sesi', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->withSession(['status' => 'mapel-dibuat'])->get('/dashboard')
        ->assertOk()
        ->assertSee('Mapel berhasil dibuat.');

    $this->actingAs($admin)->from('/admin/mapel/create')->followingRedirects()->post('/admin/mapel', [
        'kode' => 'MTK',
        'tingkat_dari' => 1,
        'tingkat_sampai' => 6,
    ])->assertOk()->assertSee('The nama field is required.');
});
