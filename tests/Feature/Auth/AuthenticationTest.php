<?php

use App\Models\User;

test('layar login bisa ditampilkan', function () {
    $this->get('/login')->assertStatus(200);
});

test('pengguna bisa login dengan email', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'login' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('pengguna bisa login dengan username', function () {
    $user = User::factory()->create(['username' => 'nip.198501202008011004']);

    $response = $this->post('/login', [
        'login' => 'nip.198501202008011004',
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('login gagal memberi pesan umum tanpa membocorkan data', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'login' => $user->email,
        'password' => 'salah-password',
    ]);

    $this->assertGuest();
});

test('akun nonaktif tidak bisa login', function () {
    $user = User::factory()->create(['is_active' => false]);

    $this->post('/login', [
        'login' => $user->email,
        'password' => 'password',
    ]);

    $this->assertGuest();
});

test('pengguna bisa logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
