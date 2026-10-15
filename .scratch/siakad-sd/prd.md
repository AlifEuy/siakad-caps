# PRD: SIAKAD SD — Sistem Informasi Akademik Sekolah Dasar (Kurikulum Merdeka)

Status: draft-menunggu-konfirmasi

> Dokumen ini milik stakeholder: menjawab **mengapa** dibangun, **siapa** yang dilayani, **apa** yang masuk/keluar, dan **bagaimana sukses diukur**.
> Teknis **bagaimana** ada di spec (`./spec.md`), bukan di sini.

## 1. Latar & Masalah

Banyak SD masih menjalankan administrasi akademik secara manual: pendaftaran ditulis di buku atau spreadsheet, Absensi direkap di kertas, nilai diolah per guru dengan format berbeda, dan Rapor disusun menjelang pembagian dengan risiko salah salin. Gejalanya: data Siswa ganda antara PPDB dan kelas, Orang Tua bertanya status pendaftaran dan nilai lewat chat personal, serta penyusunan Rapor Kurikulum Merdeka (deskripsi per TP, P5 terpisah, ketidakhadiran, catatan wali) memakan waktu berminggu-minggu.

Kurikulum Merdeka menambah beban itu: penilaian memakai TP dan KKTP per guru (tanpa KKM global), nilai formatif tidak boleh masuk Rapor, dan P5 dilaporkan terpisah — aturan yang sulit ditegakkan konsisten tanpa sistem. Momennya tepat sekarang karena struktur Merdeka SD yang berlaku (Permendikdasmen 13/2025) sudah diriset dan siap dijadikan acuan (`docs/research/kurikulum-merdeka-sd.md`), dan sekolah membutuhkan satu alur utuh PPDB → Rapor sebelum tahun ajaran berjalan.

## 2. Pengguna & Persona

- **Admin (operator sekolah).** Jobs-to-be-done: membuka dan menutup periode PPDB sesuai kuota; memverifikasi berkas dan mengumumkan hasil; menjaga satu data master Siswa, Guru, Rombel, Tahun Ajaran, dan Semester; memfinalkan Kenaikan Kelas dan Kelulusan; menyebarkan Pengumuman resmi.
- **Guru Kelas (wali Rombel).** Jobs-to-be-done: mengisi Absensi harian Rombelnya; menginput nilai mapel yang diampu plus catatan wali; mencetak Rapor Semester yang siap ditandatangani.
- **Guru Mapel (lintas Rombel).** Jobs-to-be-done: menginput nilai mapel yang diampu di tiap Rombel yang diajar, tanpa dibebani Absensi.
- **Orang Tua.** Jobs-to-be-done: mendaftar PPDB dari rumah dan memantau statusnya; melihat Absensi dan nilai anak; mengunduh Rapor PDF; membaca Pengumuman. Satu akun harus cukup untuk semua anaknya (kakak-beradik) dengan pemilih anak.
- Bukan pengguna: Siswa (tidak login), Dinas (tidak ada integrasi), dan pihak keuangan (tidak ada modul pembayaran).

## 3. Tujuan & Metrik Sukses

1. **Satu alur utuh berjalan dalam satu Tahun Ajaran.** Diukur dari: PPDB (daftar → daftar ulang), Absensi harian, penilaian, Rapor Semester, dan Kenaikan Kelas semuanya diproses di dalam sistem untuk minimal satu Rombel per tingkat.
2. **Rapor Merdeka terbit tepat waktu dan sah.** Diukur dari: 100% Siswa aktif punya Rapor Semester berisi nilai + deskripsi per mapel, P5 terpisah, ekstrakurikuler, ketidakhadiran S/I/A, catatan wali, dan pengesahan — siap print A4/F4.
3. **Orang Tua mandiri tanpa bertanya manual.** Diukur dari: status PPDB, Absensi, nilai, Rapor, dan Pengumuman dapat dilihat/diunduh sendiri oleh Orang Tua untuk anaknya, termasuk yang punya lebih dari satu anak dalam satu akun.

## 4. Scope: In / Out

**In (batas produk ini):** Pengaturan Sekolah (profil, kop, hari libur mingguan, jam); akun 4 peran + tautan Ortu–anak; PPDB online (formulir, upload KK/akta, verifikasi, seleksi usia + domisili, kuota + cadangan, daftar ulang); data master (Siswa, Guru, Rombel, Tahun Ajaran, Semester, mapel tervalidasi per tingkat); Jadwal mingguan per Rombel; Absensi harian H/I/S/A oleh Guru Kelas; TP + KKTP + rubrik; nilai formatif vs sumatif dengan agregasi sumatif-only; P5 (6 tema, rapor terpisah); ekstrakurikuler (Pramuka wajib + pilihan); Rapor Merdeka per Semester + unduhan PDF; rekomendasi Kenaikan Kelas berwarna + keputusan Admin + carry-over; Kelulusan kelas 6 dan status pindah/keluar; Pengumuman. Bagian ini memiliki ringkasan teknis di spec; PRD ini yang memegang batasnya.

**Out (eksplisit tidak dibangun):** Keuangan/SPP/pembayaran; surat keterangan (aktif, pindah, lulus); multi-sekolah/SaaS dan PPDB antar-sekolah; integrasi Dapodik/e-Rapor; kurikulum selain Merdeka; tes akademik dalam PPDB; notifikasi real-time (email/WA).

## 5. Kebutuhan Fungsional

- RQ-01: Admin dapat mengatur profil sekolah dan kop Rapor.
- RQ-02: Admin dapat mengatur hari libur mingguan (default Minggu, dapat diganti Jumat), jam pelajaran, dan jam pulang default; Jadwal dan Absensi mengikuti pengaturan ini.
- RQ-03: Admin dapat membuat akun Guru Kelas dan Guru Mapel; akun Orang Tua terbuat otomatis saat mendaftar PPDB.
- RQ-04: Admin dapat menautkan satu akun Orang Tua ke beberapa Siswa; Orang Tua dapat berpindah anak aktif.
- RQ-05: Admin dapat mengatur kuota, periode, dan usia minimal PPDB.
- RQ-06: Orang Tua dapat mendaftar PPDB online dengan upload KK/akta dan memantau status (menunggu verifikasi / lolos / cadangan / ditolak).
- RQ-07: Admin dapat memverifikasi berkas, menyeleksi berdasar usia lalu domisili tanpa tes akademik, menempatkan kelebihan pendaftar ke daftar cadangan berurutan, dan mendaftar-ulang yang lolos menjadi Siswa.
- RQ-08: Admin dapat mengelola Siswa, Guru, Rombel (tepat satu Guru Kelas per Rombel), Tahun Ajaran, dan Semester (satu yang aktif).
- RQ-09: Sistem menolak mapel yang tidak sesuai tingkat (mis. IPAS di kelas I–II).
- RQ-10: Pengguna dapat menyusun Jadwal mingguan per Rombel; sistem menolak Jadwal di hari libur mingguan.
- RQ-11: Guru Kelas dapat menginput Absensi harian H/I/S/A per Rombel; Orang Tua dapat melihat rekapnya.
- RQ-12: Guru dapat mengelola TP per mapel per fase dan menetapkan KKTP + rubrik per TP.
- RQ-13: Guru dapat menginput nilai formatif dan sumatif terpisah; nilai akhir dihitung hanya dari sumatif.
- RQ-14: Guru dapat menginput nilai P5 (2–3 projek/tahun) dan nilai ekstrakurikuler kualitatif.
- RQ-15: Guru Kelas dapat menulis catatan wali per Siswa per Semester.
- RQ-16: Guru Kelas dapat mencetak Rapor Merdeka per Semester dengan 10 komponen normatif dan pengesahan; Orang Tua dapat mengunduhnya sebagai PDF siap print.
- RQ-17: Sistem menampilkan rekomendasi Kenaikan Kelas berkode warna (hijau/kuning/merah) berdasar ketuntasan TP dengan ambang 0 / 1–3 / >3 tak tuntas (P5 MB memicu merah); Admin mengambil keputusan akhir termasuk hasil musyawarah untuk kasus merah.
- RQ-18: TP tak tuntas terbawa sebagai tindak lanjut ke kelas berikut.
- RQ-19: Admin dapat memproses Kelulusan kelas 6 serta status pindah/keluar yang menghentikan data akademik Siswa.
- RQ-20: Admin dapat memposting Pengumuman untuk Guru dan Orang Tua.
- RQ-21: Presensi harian terkunci otomatis setelah jam pulang default; Admin dapat membuka kunci untuk keperluan tertentu (mis. Guru Kelas kelupaan mengisi).

## 6. Kebutuhan Non-Fungsional

- **Bahasa & keterbacaan:** seluruh antarmuka Bahasa Indonesia; istilah mengikuti glossary produk; Rapor terbaca baik saat dicetak A4/F4.
- **Keamanan & privasi:** setiap peran hanya melihat data yang menjadi haknya; Orang Tua hanya melihat anak tertaut; akun guru dibuat Admin; kata sandi tidak disimpan dalam bentuk terbaca.
- **Ketersediaan & konektivitas:** berjalan di browser umum melalui koneksi internet sekolah yang tipikal; tidak ada kebutuhan offline atau aplikasi mobile.
- **Kinerja:** halaman kerja harian (Absensi satu Rombel, input nilai satu mapel) merespons dalam waktu yang wajar untuk satu sekolah; pencetakan Rapor satu Rombel selesai tanpa timeout.
- **Keterpeliharaan:** aturan yang mungkin berubah tiap tahun (kuota, usia minimal, hari libur, ambang rekomendasi) berupa pengaturan, bukan kode yang diubah manual.

## 7. Asumsi, Risiko & Pertanyaan Terbuka

- **Asumsi:** satu sekolah tunggal; satu Tahun Ajaran aktif dalam satu waktu; pendekatan mapel atau tematik sama-sama didukung; data awal dimasukkan manual oleh Admin (belum ada kebutuhan impor massal yang disepakati).
- **Risiko regulasi:** nomenklatur 2025 bergeser PPDB → SPMB dan P5 → kokurikuler (8 dimensi); produk memakai PPDB/P5 sesuai keputusan, tetapi juknis tahun berjalan dapat mengubah validasi — perlu kalibrasi tiap tahun ajaran.
- **Risiko adopsi:** Guru Kelas dan Orang Tua dengan literasi digital rendah mungkin kesulitan; mitigasi berupa alur sesedikit mungkin dan label Bahasa Indonesia yang konsisten (belum diuji ke pengguna nyata).
- **Risiko data:** tanpa integrasi Dapodik, NIS/NISN dan status pindah bergantung pada ketelitian Admin.
- **Terbuka:** apakah daftar cadangan PPDB perlu batas waktu konfirmasi sebelum kursi hangus? Apakah ambang rekomendasi 1–3 perlu jadi pengaturan per sekolah sejak hari pertama atau cukup default global? Apakah impor Excel data awal dibutuhkan sebelum go-live?
