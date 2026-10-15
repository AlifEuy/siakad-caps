<?php

use App\Models\User;

test('halaman profil bisa ditampilkan', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/profile')->assertOk();
});

test('info profil bisa diubah termasuk username', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->patch('/profile', [
        'name' => 'Pengguna Uji',
        'username' => 'pengguna.uji',
        'email' => 'uji@example.com',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/profile');

    $user->refresh();

    expect($user->name)->toBe('Pengguna Uji')
        ->and($user->username)->toBe('pengguna.uji')
        ->and($user->email)->toBe('uji@example.com');
});

test('username tidak boleh dipakai akun lain', function () {
    User::factory()->create(['username' => 'sudah.dipakai']);
    $user = User::factory()->create();

    $response = $this->actingAs($user)->from('/profile')->patch('/profile', [
        'name' => $user->name,
        'username' => 'sudah.dipakai',
        'email' => $user->email,
    ]);

    $response->assertSessionHasErrors('username');
});

test('pengguna tidak bisa menghapus akunnya sendiri', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->delete('/profile', [
        'password' => 'password',
    ]);

    $response->assertStatus(405);
    expect($user->fresh())->not->toBeNull();
});
