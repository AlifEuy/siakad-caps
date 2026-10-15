<?php

use App\Models\User;

test('tamu yang membuka halaman pertama diarahkan ke login', function () {
    $this->get('/')->assertRedirect('/login');
});

test('pengguna login yang membuka halaman pertama diarahkan ke dasbor', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/')->assertRedirect('/dashboard');
});

test('dasbor menampilkan statistik data master', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get('/dashboard')
        ->assertOk()
        ->assertSee('Dashboard')
        ->assertSee('Siswa Aktif');
});
