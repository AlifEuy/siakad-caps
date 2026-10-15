<?php

use App\Models\User;

test('skrip datatables dirender di semua halaman index admin', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $halaman = [
        '/admin/pengguna' => "initTabelData('#tabel-pengguna'",
        '/admin/tahun-ajaran' => "initTabelData('#tabel-tahun'",
        '/admin/semester' => "initTabelData('#tabel-semester'",
        '/admin/mapel' => "initTabelData('#tabel-mapel'",
        '/admin/rombel' => "initTabelData('#tabel-rombel'",
        '/admin/guru' => "initTabelData('#tabel-guru'",
        '/admin/siswa' => "initTabelData('#tabel-siswa'",
    ];

    foreach ($halaman as $url => $skrip) {
        $this->actingAs($admin)->get($url)->assertSee($skrip, false);
    }
});
