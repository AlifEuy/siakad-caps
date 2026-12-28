<?php

use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('halaman edit pengguna merender status akun untuk setiap peran', function (string $role) {
    $pengguna = User::factory()->create(['role' => $role]);

    $response = $this->actingAs($this->admin)->get(route('admin.pengguna.edit', $pengguna));

    $response->assertOk()->assertSee('Status Akun')->assertSee('Aktif');

    if (in_array($role, ['guru_kelas', 'guru_mapel'], true)) {
        $response->assertSee(route('admin.guru.edit', $pengguna), false);
    }
})->with(['admin', 'guru_kelas', 'guru_mapel', 'orang_tua']);

test('admin bisa membuat akun admin', function () {
    $response = $this->actingAs($this->admin)->post('/admin/pengguna', [
        'name' => 'Admin Baru',
        'username' => 'admin.baru',
        'email' => 'admin.baru@sdn01.sch.id',
        'password' => 'rahasia-awal-123',
        'password_confirmation' => 'rahasia-awal-123',
        'role' => 'admin',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/pengguna');

    $akun = User::where('username', 'admin.baru')->first();

    expect($akun)->not->toBeNull()->and($akun->role)->toBe('admin');

    $this->post('/logout');
    $this->post('/login', ['login' => 'admin.baru', 'password' => 'rahasia-awal-123']);
    $this->assertAuthenticatedAs($akun);
});

test('admin bisa membuat akun admin dengan generate password', function () {
    $response = $this->actingAs($this->admin)->post('/admin/pengguna', [
        'name' => 'Admin Generate',
        'username' => 'admin.generate',
        'email' => 'admin.generate@sdn01.sch.id',
        'role' => 'admin',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/pengguna')->assertSessionHas('kredensial');

    $kredensial = session('kredensial');
    expect($kredensial['password'])->toHaveLength(10);

    $akun = User::where('username', 'admin.generate')->first();

    expect($akun)->not->toBeNull()->and($akun->role)->toBe('admin');

    $this->post('/logout');
    $this->post('/login', ['login' => 'admin.generate', 'password' => $kredensial['password']]);
    $this->assertAuthenticatedAs($akun);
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

test('password kosong ditolak saat reset', function () {
    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $response = $this->actingAs($this->admin)->put("/admin/pengguna/{$guru->id}/password", []);

    $response->assertSessionHasErrors('password');
});

test('admin bisa reset password dengan generate (terisi via tombol)', function () {
    $guru = User::factory()->create(['role' => 'guru_kelas']);

    $response = $this->actingAs($this->admin)->put("/admin/pengguna/{$guru->id}/password", [
        'password' => 'acakHasilGenerate123',
        'password_confirmation' => 'acakHasilGenerate123',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/admin/pengguna');

    $this->post('/logout');
    $this->post('/login', ['login' => $guru->username, 'password' => 'acakHasilGenerate123']);
    $this->assertAuthenticatedAs($guru);
});
