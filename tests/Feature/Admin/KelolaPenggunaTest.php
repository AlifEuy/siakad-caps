<?php

use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('admin bisa membuat akun guru', function () {
    $response = $this->actingAs($this->admin)->post('/admin/pengguna', [
        'name' => 'Ibu Ratna Dewi',
        'username' => 'ratna.dewi',
        'email' => 'ratna.dewi@sdn01.sch.id',
        'password' => 'rahasia-awal-123',
        'password_confirmation' => 'rahasia-awal-123',
        'role' => 'guru_kelas',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/pengguna');

    $guru = User::where('username', 'ratna.dewi')->first();

    expect($guru)->not->toBeNull()->and($guru->role)->toBe('guru_kelas');

    $this->post('/logout');
    $this->post('/login', ['login' => 'ratna.dewi', 'password' => 'rahasia-awal-123']);
    $this->assertAuthenticatedAs($guru);
});

test('username email dan peran divalidasi saat membuat akun', function () {
    User::factory()->create(['username' => 'sudah.ada', 'email' => 'ada@sekolah.id']);

    $response = $this->actingAs($this->admin)->from('/admin/pengguna')->post('/admin/pengguna', [
        'name' => 'X',
        'username' => 'sudah.ada',
        'email' => 'ada@sekolah.id',
        'password' => 'rahasia-awal-123',
        'password_confirmation' => 'rahasia-awal-123',
        'role' => 'kepala_dinas',
    ]);

    $response->assertSessionHasErrors(['username', 'email', 'role']);
});

test('admin bisa mereset password pengguna', function () {
    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $response = $this->actingAs($this->admin)->put("/admin/pengguna/{$guru->id}/password", [
        'password' => 'baru-di-reset-123',
        'password_confirmation' => 'baru-di-reset-123',
    ]);

    $response->assertSessionHasNoErrors();

    $this->post('/logout');
    $this->post('/login', ['login' => $guru->username, 'password' => 'baru-di-reset-123']);
    $this->assertAuthenticatedAs($guru);
});

test('admin bisa menonaktifkan dan mengaktifkan akun', function () {
    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $this->actingAs($this->admin)->patch("/admin/pengguna/{$guru->id}/status", ['is_active' => false]);
    expect($guru->refresh()->is_active)->toBeFalse();

    $this->post('/logout');
    $this->post('/login', ['login' => $guru->username, 'password' => 'password']);
    $this->assertGuest();

    $this->actingAs($this->admin)->patch("/admin/pengguna/{$guru->id}/status", ['is_active' => true]);
    expect($guru->refresh()->is_active)->toBeTrue();
});
