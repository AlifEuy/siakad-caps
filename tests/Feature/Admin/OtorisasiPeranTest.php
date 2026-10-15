<?php

use App\Models\User;

test('tamu yang membuka area admin diarahkan ke login', function () {
    $this->get('/admin/pengaturan')->assertRedirect('/login');
    $this->get('/admin/pengguna')->assertRedirect('/login');
});

test('selain admin tidak bisa membuka area admin', function () {
    foreach (['guru_kelas', 'guru_mapel', 'orang_tua'] as $role) {
        $user = User::factory()->create(['role' => $role]);

        $this->actingAs($user)->get('/admin/pengaturan')->assertForbidden();
        $this->actingAs($user)->get('/admin/pengguna')->assertForbidden();
    }
});

test('admin bisa membuka area admin', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get('/admin/pengaturan')->assertOk();
    $this->actingAs($admin)->get('/admin/pengguna')->assertOk();
});

test('navigasi jadwal tampil sesuai peran', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $this->actingAs($admin)->get('/dashboard')
        ->assertSee('/admin/jadwal', false)
        ->assertDontSee('/guru/jadwal');

    $this->actingAs($guru)->get('/dashboard')
        ->assertSee('/guru/jadwal', false)
        ->assertDontSee('/admin/jadwal');
});
