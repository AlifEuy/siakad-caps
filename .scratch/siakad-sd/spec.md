# Spec: SIAKAD SD Full (PPDB → Rapor, Kurikulum Merdeka)

Status: ready-for-agent

## Problem Statement

Sekolah dasar membutuhkan satu sistem informasi akademik yang utuh dari penerimaan siswa baru sampai rapor, mengikuti Kurikulum Merdeka. Saat ini repo masih Laravel fresh tanpa model akademik apa pun, sehingga semua proses (PPDB, data master, jadwal, absensi, penilaian, rapor, kenaikan kelas, portal orang tua) belum ada dan perlu dibangun dari nol untuk satu sekolah, dengan pengaturan yang cukup fleksibel agar bisa dipakai MI/madrasah tanpa ubah kode.

## Solution

Bangun SIAKAD satu sekolah yang mencakup alur penuh: Pengaturan Sekolah → PPDB → Data Master (Siswa, Guru, Rombel, Tahun Ajaran, Semester) → Jadwal → Absensi → Penilaian (TP sumatif-only, P5, ekstrakurikuler) → Rapor Merdeka per Semester → Kenaikan Kelas berbasis rekomendasi sistem + keputusan Admin → Portal Orang Tua (multi-anak, read-only) + Pengumuman. Seluruh UI Bahasa Indonesia, rapor PDF siap print, hari libur mingguan configurable (default Minggu). Istilah mengikuti `GLOSSARY.md`; aturan akademik mengikuti `docs/research/kurikulum-merdeka-sd.md`.

## User Stories

### Pengaturan Sekolah & Akun

1. As an Admin, I want to mengatur profil sekolah (nama, NPSN, alamat, kepala sekolah, logo/kop rapor), so that dokumen resmi memakai identitas yang benar.
2. As an Admin, I want to mengatur hari libur mingguan (default Minggu, bisa diganti Jumat) dan jam pelajaran, so that jadwal dan absensi mengikuti tanpa ubah kode dan bisa dipakai madrasah.
3. As an Admin, I want to membuatkan akun Guru Kelas dan Guru Mapel, so that mereka bisa login sesuai perannya.
4. As an Orang Tua, I want to akun saya otomatis terbuat saat mendaftar PPDB, so that saya langsung bisa memantau status pendaftaran.
5. As an Admin, I want to menautkan satu akun Orang Tua ke lebih dari satu Siswa (kakak-beradik), so that orang tua cukup satu login untuk semua anaknya.
6. As an Orang Tua dengan banyak anak, I want to memilih anak aktif di dashboard, so that absensi, nilai, dan rapor yang tampil selalu milik anak yang dipilih.

### PPDB

7. As an Orang Tua, I want to mendaftar PPDB online (isi formulir + upload KK/akta lahir), so that saya tidak perlu datang ke sekolah untuk mendaftar.
8. As an Admin, I want to mengatur kuota daya tampung, periode pendaftaran, dan usia minimal, so that seleksi berjalan sesuai kapasitas dan aturan.
9. As an Admin, I want to memverifikasi berkas pendaftar, so that hanya data valid yang lanjut ke seleksi.
10. As an Admin, I want to seleksi berdasar usia dan domisili tanpa tes akademik (tanpa calistung), so that aturan sesuai regulasi SD.
11. As an Admin, I want to pendaftar melebihi kuota masuk daftar cadangan, so that kursi kosong bisa diisi berurutan.
12. As an Orang Tua, I want to melihat status pendaftaran anak saya (menunggu verifikasi / lolos / cadangan / ditolak), so that saya tahu langkah berikutnya.
13. As an Admin, I want to daftar ulang pendaftar lolos menjadi Siswa kelas 1, so that data akademiknya mulai berjalan.

### Data Master

14. As an Admin, I want to mengelola data Siswa (NIS, NISN, identitas, Orang Tua tertaut), so that seluruh modul memakai satu sumber data.
15. As an Admin, I want to mengelola data Guru (NIP, status Guru Kelas vs Guru Mapel), so that penugasan mengajar jelas.
16. As an Admin, I want to mengelola Rombel per tingkat (mis. 1A, 1B) dengan tepat satu Guru Kelas sebagai wali, so that tanggung jawab tiap kelas jelas.
17. As an Admin, I want to mengelola Tahun Ajaran dan dua Semester (Ganjil/Genap) dengan satu yang aktif, so that seluruh transaksi akademik terikat periode yang benar.
18. As a system, I want to validasi mapel per kelas mengikuti struktur Merdeka (IPAS mulai kelas III; Bahasa Inggris wajib III–VI; Koding & KA pilihan V–VI), so that jadwal dan penilaian tidak bisa memakai mapel yang salah tingkat.

### Jadwal & Absensi

19. As an Admin atau Guru Kelas, I want to menyusun jadwal mingguan per Rombel (hari aktif, rentang jam mulai–selesai, jenis Mapel/Ngaji/Upacara/Istirahat, mapel, pengajar), so that kegiatan mengajar terjadwal.
20. As a system, I want to menolak jadwal di hari libur mingguan, so that Minggu (atau Jumat bila dikonfigurasi) selalu kosong.
21. As a Guru Kelas, I want to menginput absensi harian per Rombel (Hadir/Izin/Sakit/Alpa), so that kehadiran tercatat per hari.
22. As a Guru Mapel, I want to tidak dibebani input absensi, so that saya fokus mengajar.
23. As an Orang Tua, I want to melihat rekap absensi anak saya per bulan/semester, so that saya memantau kehadiran.

### Penilaian (TP, Sumatif-only, P5, Ekstrakurikuler)

24. As a Guru, I want to mengelola TP per mapel per fase (bebas format, mengacu CP), so that penilaian punya acuan yang sah.
25. As a Guru, I want to menetapkan KKTP per TP dengan rubrik 4 level, so that ketuntasan dinilai per TP tanpa KKM global.
26. As a Guru, I want to menginput nilai formatif dan sumatif secara terpisah, so that formatif tercatat untuk pembinaan tetapi tidak memengaruhi nilai akhir.
27. As a system, I want to agregasi nilai akhir hanya dari sumatif (formatif dikecualikan), so that aturan PPA dipatuhi.
28. As a Guru, I want to menginput nilai Proyek P5 (2–3 projek/tahun, 6 tema SD) dengan skala MB/SB/BSH/SAB, so that kokurikuler terdokumentasi dan rapor P5 terpisah bisa dicetak.
29. As a Guru, I want to menginput nilai ekstrakurikuler (Pramuka wajib + pilihan) secara kualitatif, so that muncul di rapor.
30. As a Guru Kelas, I want to menulis catatan wali per Siswa per Semester, so that rapor punya narasi pembina.

### Rapor & Pengumuman

31. As a Guru Kelas, I want to mencetak rapor Merdeka per Semester (nilai + deskripsi per mapel, P5 terpisah, ekstrakurikuler, ketidakhadiran S/I/A, catatan, status naik, TTD ortu/wali/kepsek + NIP + stempel + tanggal), so that dokumen siap dibagikan dan ditandatangani.
32. As an Orang Tua, I want to mengunduh rapor PDF anak saya (A4/F4 siap print), so that saya punya arsip resmi.
33. As an Admin, I want to memposting pengumuman untuk Guru dan Orang Tua, so that informasi resmi tersebar.

### Kenaikan Kelas & Kelulusan

34. As a system, I want to memberi rekomendasi kenaikan per Siswa berbasis ketuntasan TP (Hijau = semua tuntas → Disarankan Naik; Kuning = 1–3 tak tuntas → Naik Bersyarat + tindak lanjut carry-over; Merah = >3 tak tuntas atau P5 MB → Musyawarah), so that Admin punya dasar objektif.
35. As a system, I want to menampilkan rekomendasi dengan kode warna (hijau/kuning/merah), so that kondisi tiap siswa terbaca sekilas.
36. As an Admin, I want to keputusan akhir naik/tidak naik tetap di tangan saya (termasuk hasil musyawarah wali + ortu + kepsek untuk kasus merah), so that sistem membantu, bukan menggantikan.
37. As a system, I want to TP tak tuntas terbawa sebagai tindak lanjut ke kelas berikut, so that tidak ada nilai yang hilang diam-diam.
38. As an Admin, I want to memproses kelulusan khusus kelas 6 dan status non-aktif (pindah/keluar) yang menghentikan data akademiknya, so that data siswa selalu mencerminkan kenyataan.

### Kunci Presensi

39. As a system, I want to presensi harian terkunci otomatis setelah jam pulang default, so that pengisian tepat waktu dan tidak bisa diubah diam-diam.
40. As an Admin, I want to membuka kunci presensi yang terkunci untuk keperluan tertentu (mis. Guru Kelas kelupaan), so that koreksi tetap mungkin dengan kendali.

## Implementation Decisions

- Modul dibangun berurutan: Pengaturan Sekolah → Akun & Peran → PPDB → Data Master → Jadwal → Absensi → TP/ATP & KKTP → Nilai (sumatif-only) → P5 → Ekstrakurikuler → Rapor → Kenaikan → Portal Ortu → Pengumuman.
- Peran dan otorisasi: Admin penuh; Guru Kelas (rombelnya: jadwal, absensi, nilai mapel yang diampu, catatan, rapor); Guru Mapel (nilai mapel yang diampu lintas rombel, tanpa absensi); Orang Tua (read-only atas anak tertaut + daftar PPDB + unduh rapor). Siswa tanpa akun.
- Relasi Orang Tua–Siswa many-to-many (satu akun banyak anak) dengan konteks anak aktif per sesi tampilan.
- Skema data mencakup: sekolah/pengaturan; pengguna + peran; siswa; guru; rombel; tahun ajaran; semester; mapel (dengan validasi per tingkat); jadwal; absensi harian; CP/ATP/TP; KKTP + rubrik; nilai formatif vs sumatif; P5 (projek, tema, nilai); ekstrakurikuler; rapor; kenaikan (rekomendasi, warna, keputusan, carry-over); pengumuman; tautan ortu-anak.
- Validasi struktur Merdeka dari riset: fase A/B/C; IPAS mulai kelas III; Inggris wajib III–VI; Koding & KA pilihan V–VI; 1 JP = 35 menit; pendekatan mapel atau tematik didukung.
- Aturan penilaian: formatif tidak masuk agregasi akhir; KKTP per TP tanpa ambang global; P5 memakai 6 tema SD dengan rapor terpisah dan siap transisi nomenklatur kokurikuler 8 dimensi.
- Rekomendasi kenaikan: ambang 0 / 1–3 / >3 TP tak tuntas (plus P5 MB memicu merah); absensi hanya informasi. Warna hijau/kuning/merah di daftar.
- Hari aktif mengikuti pengaturan hari libur mingguan; penjadwalan dan pengisian absensi di hari libur ditolak.
- Presensi harian terkunci otomatis setelah jam pulang default dari pengaturan; penulisan setelah terkunci ditolak kecuali Admin membuka kunci ( tercatat sebagai koreksi terkendali ).
- PPDB: kuota, periode, usia minimal terkonfigurasi; seleksi usia → jarak; tanpa tes calistung; daftar cadangan FIFO; daftar ulang mengubah status pendaftar menjadi Siswa.
- Rapor PDF memakai kop dari pengaturan sekolah; ukuran A4/F4; komponen 10 item normatif dari riset.
- UI seluruhnya Bahasa Indonesia.
- Single-school: tidak ada isolasi multi-sekolah; fleksibilitas antar-lembaga hanya via pengaturan.

## Testing Decisions

- Uji perilaku eksternal, bukan detail implementasi: setiap klaim diuji lewat request HTTP dan state yang terlihat (database, PDF ter-generate, label/warna rekomendasi).
- Seam utama tunggal: HTTP feature tests Pest (alur PPDB end-to-end, absensi harian, agregasi sumatif-only, cetak rapor, rekomendasi + keputusan kenaikan, portal ortu multi-anak, penolakan jadwal di hari libur).
- Unit test hanya untuk logika bercabang yang layak diisolasi (agregasi sumatif-only, mesin rekomendasi hijau/kuning/merah) bila HTTP test tidak cukup tajam.
- Prior art: hanya Pest example bawaan (Feature + Unit) — belum ada pola uji domain; pola baru yang dibuat di sini menjadi acuan berikutnya.
- Kasus batas wajib: pendaftar over kuota → cadangan; TP tak tuntas carry-over; ortu 2 anak; jadwal di hari libur ditolak; formatif tidak mengubah nilai akhir; IPAS di kelas I–II ditolak; kenaikan merah tanpa musyawarah tidak bisa difinalkan; presensi setelah jam pulang ditolak, dan bisa diisi kembali setelah Admin membuka kunci.

## Out of Scope

- Modul keuangan/SPP/pembayaran/tagihan.
- Surat keterangan (aktif, pindah/keluar, lulus) — cetak hanya rapor (+ rapor P5 terpisah).
- Multi-sekolah/SaaS, PPDB antar-sekolah, integrasi Dapodik/e-Rapor impor-ekspor.
- Kurikulum selain Merdeka (K13 tidak didukung).
- Tes akademik/CBT dalam PPDB; seleksi non-usia/jarak.
- Notifikasi real-time (email/WA) — pengumuman dalam aplikasi saja.

## Further Notes

- Acuan regulasi penuh di `docs/research/kurikulum-merdeka-sd.md` (sumber primer + URL per klaim).
- Flag penamaan: regulasi 2025 menggeser PPDB → SPMB dan P5 → kokurikuler; spec ini tetap memakai PPDB/P5 sesuai keputusan grill, validasi mengikuti juknis tahun berjalan.
- Istilah memakai `GLOSSARY.md`; istilah kandidat dari riset (KKTP, CP/ATP, Kokurikuler) diusulkan masuk glossary saat implementasi modul penilaian.
- Keputusan Q12→Q20: rekomendasi sistem + keputusan Admin + warna adalah hasil grill ronde 6; ambang default 0/1–3/>3 dapat diubah via pengaturan bila dibutuhkan.
