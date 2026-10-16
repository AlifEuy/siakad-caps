<?php

namespace App\Support;

class StatusPesan
{
    public const PESAN = [
        'nilai-disimpan' => 'Nilai berhasil disimpan.',
        'tp-dibuat' => 'TP berhasil dibuat.',
        'tp-diubah' => 'TP berhasil diubah.',
        'tp-dihapus' => 'TP berhasil dihapus.',
        'p5-dibuat' => 'Projek P5 berhasil dibuat.',
        'p5-diubah' => 'Projek P5 berhasil diubah.',
        'p5-dihapus' => 'Projek P5 berhasil dihapus.',
        'p5-disimpan' => 'Nilai P5 berhasil disimpan.',
        'ekskul-dibuat' => 'Ekstrakurikuler berhasil dibuat.',
        'ekskul-diubah' => 'Ekstrakurikuler berhasil diubah.',
        'ekskul-dihapus' => 'Ekstrakurikuler berhasil dihapus.',
        'ekskul-disimpan' => 'Nilai ekstrakurikuler berhasil disimpan.',
        'catatan-disimpan' => 'Catatan wali berhasil disimpan.',
        'rapor-difinalisasi' => 'Rapor berhasil difinalisasi.',
        'rapor-dibuka' => 'Kunci rapor berhasil dibuka.',
        'kenaikan-dieksekusi' => 'Kenaikan kelas berhasil dieksekusi.',
        'jadwal-dibuat' => 'Jadwal berhasil dibuat.',
        'jadwal-diubah' => 'Jadwal berhasil diubah.',
        'jadwal-dihapus' => 'Jadwal berhasil dihapus.',
        'pengumuman-dibuat' => 'Pengumuman berhasil dibuat.',
        'pengumuman-diubah' => 'Pengumuman berhasil diubah.',
        'pengumuman-dihapus' => 'Pengumuman berhasil dihapus.',
        'pengaturan-disimpan' => 'Pengaturan berhasil disimpan.',
        'mapel-dibuat' => 'Mapel berhasil dibuat.',
        'mapel-diubah' => 'Mapel berhasil diubah.',
        'mapel-dihapus' => 'Mapel berhasil dihapus.',
        'guru-diaktifkan' => 'Guru berhasil diaktifkan.',
        'guru-dinonaktifkan' => 'Guru berhasil dinonaktifkan.',
        'wali-diganti' => 'Wali pengganti berhasil disimpan.',
        'absensi-disimpan' => 'Presensi berhasil disimpan.',
        'profile-updated' => 'Profil berhasil diperbarui.',
        'password-updated' => 'Kata sandi berhasil diperbarui.',
        'siswa-diaktifkan' => 'Siswa berhasil diaktifkan.',
        'siswa-dinonaktifkan' => 'Siswa berhasil dinonaktifkan.',
        'siswa-dibuat' => 'Siswa berhasil dibuat.',
        'siswa-diubah' => 'Siswa berhasil diubah.',
        'siswa-dihapus' => 'Siswa berhasil dihapus.',
        'siswa-diimpor' => 'Siswa berhasil diimpor.',
        'daftar-ulang-berhasil' => 'Daftar ulang berhasil.',
    ];

    public static function untuk(?string $kode): ?string
    {
        if ($kode === null || $kode === '') {
            return null;
        }

        if (isset(self::PESAN[$kode])) {
            return self::PESAN[$kode];
        }

        // Kalimat dinamis ("3 tanggal disimpan, ...") tampil apa adanya; slug unknown disembunyikan.
        return str_contains($kode, ' ') ? $kode : null;
    }
}
