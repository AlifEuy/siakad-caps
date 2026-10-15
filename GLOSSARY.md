# SIAKAD SD

Sistem Informasi Akademik untuk satu Sekolah Dasar, mencakup alur PPDB sampai rapor, mengikuti Kurikulum Merdeka.

## Language

**Admin**:
Pengelola sistem dan data master di satu sekolah.
_Avoid_: Operator, TU

**Guru Kelas**:
Guru wali yang mendampingi satu rombel untuk sebagian besar pembelajaran dan absensi harian.
_Avoid_: Wali Kelas

**Guru Mapel**:
Guru yang mengajar mata pelajaran tertentu lintas rombel (mis. PJOK, Agama, Bahasa Inggris).
_Avoid_: Guru Bidang Studi

**Orang Tua**:
Orang tua atau wali resmi siswa yang memantau pendaftaran, absensi, nilai, dan rapor anaknya.
_Avoid_: Wali Murid

**Siswa**:
Peserta didik kelas 1–6 yang terdaftar di sekolah.
_Avoid_: Murid, Peserta Didik

## Penerimaan

**PPDB**:
Alur penerimaan siswa baru: pendaftaran oleh Orang Tua, verifikasi Admin, pengumuman hasil, dan daftar ulang menjadi Siswa.
_Avoid_: PSB, Pendaftaran

## Struktur Akademik

**Rombel**:
Satu kelas fisik per tingkat per tahun ajaran (mis. 1A), didampingi tepat satu Guru Kelas; mengacu ke baris Ganjil sebagai identitas tahun sehingga tidak duplikat per semester.
_Avoid_: Kelas, Rombongan Belajar

**Tahun Ajaran**:
Satu baris periode per semester (mis. 2025/2026 Ganjil dengan tanggal mulai–selesai); hanya satu yang aktif. Baris Ganjil menjadi identitas tahun untuk Rombel dan PPDB.
_Avoid_: Tahun Pelajaran, TAPEL

**Semester**:
Bagian dari baris Tahun Ajaran (Ganjil/Genap), bukan tabel sendiri; menentukan separuh periode berjalan.
_Avoid_: Caturwulan

## Penilaian Merdeka

**TP**:
Tujuan Pembelajaran, unit terkecil penilaian per mata pelajaran.
_Avoid_: KD, Kompetensi Dasar

**P5**:
Proyek Penguatan Profil Pelajar Pancasila, penilaian proyek lintas mapel.
_Avoid_: Projek, P5BK

**Rapor**:
Dokumen hasil belajar per Semester: nilai dan deskripsi per mapel, P5, ekstrakurikuler, ketidakhadiran, dan catatan Guru Kelas.
_Avoid_: Rapor, Raport

## Kehadiran & Jadwal

**Absensi**:
Catatan kehadiran harian per Siswa per rombel (Hadir/Izin/Sakit/Alpa), diinput oleh Guru Kelas.
_Avoid_: Presensi, Kehadiran

**Jadwal**:
Susunan mengajar mingguan per rombel (hari aktif, jam, mapel, pengajar); hanya di hari aktif sekolah.
_Avoid_: Timetable, Roster

**Hari Libur Mingguan**:
Satu hari libur rutin per pekan yang bisa dikonfigurasi (default Minggu untuk SD, bisa Jumat untuk madrasah); tidak bisa dijadwalkan dan tidak ada absensi.
_Avoid_: Hari Ahadi, Weekend

**Jam Pulang Default**:
Jam batas pengisian Absensi harian di pengaturan; lewat jam ini presensi terkunci otomatis dan hanya Admin yang bisa membukanya kembali.
_Avoid_: Jam Tutup Absensi

**Pengumuman**:
Informasi resmi dari Admin untuk Guru dan Orang Tua (mis. jadwal PPDB, pembagian rapor).
_Avoid_: Broadcast, Notifikasi

## Status Siswa

**Kenaikan Kelas**:
Keputusan Admin di akhir Tahun Ajaran (naik / tidak naik), dibantu rekomendasi sistem berbasis ketuntasan TP plus kode warna.
_Avoid_: Naik Kelas

**Kelulusan**:
Status akhir Siswa kelas 6 yang menyelesaikan seluruh jenjang SD.
_Avoid_: Lulus, Tamat
