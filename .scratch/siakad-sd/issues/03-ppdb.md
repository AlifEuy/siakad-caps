# 03: PPDB End-to-End

**What to build:** Alur PPDB penuh: pengaturan kuota, periode, dan usia minimal oleh Admin; pendaftaran online Orang Tua dengan upload KK/akta; verifikasi berkas; seleksi usia lalu domisili tanpa tes akademik; daftar cadangan berurutan; daftar ulang menjadi Siswa kelas 1 beserta akun Orang Tua.

**Blocked by:** 01 (Pengaturan Sekolah dan Auth 4 Peran), 02 (Data Master Akademik).

**Status:** resolved

## Jawaban
- Periode + wizard 3 langkah + draf + kirim + sukses + bukti PDF + cek status publik (timeline + peringkat usia→jarak) + verifikasi + pengumuman per kuota jalur + daftar ulang (NIS, Rombel kelas 1, akun Ortu, kredensial sekali-tampil).
- Deviasi dari Detail: submit diterima selama periode dibuka (kuota informatif); cadangan diputus di pengumuman. NISN siswa nullable (pendaftar baru SD umumnya belum punya).
- Suite 03 hijau (25 test), Pint bersih, visual terverifikasi di browser.

- [ ] Orang Tua bisa mendaftar online dan memantau status (menunggu verifikasi / lolos / cadangan / ditolak)
- [ ] Admin bisa verifikasi, seleksi sesuai kuota, dan mendaftar-ulang yang lolos menjadi Siswa
- [ ] Pendaftar melebihi kuota masuk cadangan berurutan; akun Orang Tua terbuat otomatis

## Detail perilaku & UI

Referensi UI wajib: `docs/templates/.../pendaftaran_ppdb_siakad_sd` (form 3 langkah), `pendaftaran_berhasil_ppdb_sd` (sukses + bukti), `cek_status_pendaftaran_ppdb_sd` + `ppdb_sdn_01_harapan_bangsa_pendaftaran_status_desktop` (cek status), `admin_ppdb_siakad_sd*` (admin, list + modal daftar ulang) + token `my_design_system/DESIGN.md`.

### Perilaku
- Publik 3 langkah berurutan: (1) Data Anak — nama, NIK 16 digit, tempat/tanggal lahir, usia per 1 Juli dihitung otomatis + label prioritas, JK, agama, jalur (Zonasi 70% / Afirmasi 15% / Perpindahan Tugas Ortu 5%), estimasi jarak + deteksi GPS; (2) Data Orang Tua/Wali; (3) Dokumen (KK, Akta, Pas foto 3×4, gambar/PDF berbatas ukuran). Simpan Draf per langkah; langkah berikutnya terkunci sampai sebelumnya valid.
- Submit saat periode dibuka (kuota tampil informatif; kelebihan pendaftar diputus di pengumuman) → nomor registrasi `PPDB-YYYY-SDxx-NNNN` + halaman sukses (salin kode, ringkasan, 3 langkah selanjutnya) + unduh bukti PDF. NIK unik: satu anak satu pendaftaran aktif.
- Cek Status publik tanpa login (nomor registrasi + tanggal lahir): kartu hasil + timeline 4 tahap (Terkirim → Diverifikasi → Pengumuman → Daftar Ulang) + peringkat sementara (Urutan X/140 Kuota) + kontak panitia. Status sama tampil di portal Ortu bila login.
- Admin: verifikasi berkas (terima/tolak + alasan), umumkan lolos/cadangan/ditolak berdasar usia lalu jarak dalam kuota jalur, daftar ulang via modal konfirmasi yang menerbitkan NIS + Rombel + akun Ortu. Kredensial Ortu ditampilkan ke Admin untuk diteruskan manual (tanpa kirim otomatis).
- Tutup: form publik ditutup di luar periode atau saat kuota jalur penuh, dengan pesan + tanggal.

### UI
- Publik mobile-first + bottom-nav (Beranda, Alur PPDB, Daftar, Cek Status, Bantuan); header T.A./gelombang + link Cek Status; bar kuota + tanggal tutup; radio-card jalur berkuota; error inline per field; sukses → CTA ganda (Cek Status, Unduh Bukti).
- Admin: kartu stat (pendaftar, terverifikasi, cadangan, kuota), search + chip status/jalur (pola ajax-filter + DataTables), tabel desktop / card list + modal Konfirmasi Daftar Ulang (3 tindakan otomatis), timeline status di halaman detail pendaftar.
- Halaman admin PPDB tanpa judul ganda (judul + breadcrumb standar dari layout); form full-width.

### Matriks peran
- Publik tanpa akun: daftar, simpan draf miliknya, cek status, unduh bukti.
- Orang Tua (login): semua milik publik + riwayat pendaftaran anak tertaut.
- Admin: verifikasi, pengumuman, daftar ulang, pengaturan PPDB.
- Guru Kelas/Mapel: seluruh PPDB → 403.
