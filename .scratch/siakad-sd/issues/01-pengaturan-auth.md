# 01: Pengaturan Sekolah dan Auth 4 Peran

**What to build:** Login untuk Admin, Guru Kelas, Guru Mapel, dan Orang Tua, plus halaman Pengaturan Sekolah (profil, kop rapor, hari libur mingguan, jam pelajaran, jam pulang default) yang mengatur perilaku seluruh sistem.

**Blocked by:** None (can start immediately).

**Status:** resolved

## Jawaban
- Auth memakai Laravel Breeze (blade) yang dipangkas: tanpa registrasi, reset, verifikasi, dan hapus-akun mandiri.
- Login username-atau-email, 4 peran, akun nonaktif ditolak, `/` → `/login`, pesan error umum.
- Pengaturan singleton + CRUD akun Admin (buat, reset password, aktif/nonaktif) + middleware `role:admin` (403 untuk lainnya).
- jQuery 3.7 + DataTables 1.13 via npm/Vite; tabel Pengguna ikut kontrak DataTables; UI login mengikuti template.
- Suite hijau (28 test), Pint bersih, `npm run build` sukses.

- [ ] Empat peran bisa login dan hanya melihat menu sesuai perannya
- [ ] Admin bisa menyimpan profil sekolah, hari libur mingguan, jam pelajaran, dan jam pulang default
- [ ] Pengaturan terbaca oleh modul lain (jadwal/absensi mengikuti hari libur dan jam pulang)

## Detail perilaku & UI

Referensi UI wajib: `docs/templates/stitch_siakad_sd_principal_dashboard/login_siakad_sd` (mobile), `login_siakad_sd_desktop` (desktop + `code.html`), token visual dari `my_design_system/DESIGN.md` (Inter, primer biru, rounded). Untuk halaman Pengaturan dan Pengguna belum ada template — ikut struktur usulan di bawah.

### Perilaku
- Login memakai **Username atau Email** + password (bukan email saja); contoh username guru memakai NIP.
- Tidak ada reset password mandiri: teks "Lupa password? Hubungi Admin/TU sekolah." Satu-satunya pemulihan adalah reset oleh Admin.
- Login gagal → banner error umum di atas form ("Username/email atau password salah..."), tanpa membocorkan mana yang salah; akun nonaktif ditolak dengan pesan status.
- "Ingat saya" mempertahankan sesi di perangkat; branding login (logo, nama sekolah, badge Tahun Ajaran + periode aktif, kontak bantuan) diambil dari Pengaturan — sebelum dilengkapi tampil nilai default.
- Admin CRUD akun Guru (nama, username unik, email unik, NIP opsional, tipe Kelas/Mapel, password awal) + reset password + aktif/nonaktif; Admin bisa membuat akun Orang Tua manual untuk siswa lama (otomatis saat PPDB dikerjakan di tiket 03).
- Pengaturan singleton: profil (nama, NPSN, alamat, kepala sekolah, logo), hari libur mingguan (default Minggu), jam pelajaran, jam pulang default (harus lebih sore dari jam masuk); NPSN numerik; logo hanya gambar berbatas ukuran.
- Siswa tidak punya akun.

### Prasyarat front-end (dikerjakan di tiket ini)
- jQuery + DataTables 1.13 belum ada di repo (terverifikasi: `app.js` kosong, package.json tanpa keduanya) — dipasang via npm dan di-bundle lewat Vite (bukan CDN) agar versi terkunci dan jalan tanpa internet.
- Layout dasar + `@stack('scripts')` dan salinan verbatim config DataTables Indonesia (kontrak skill datatables) dibangun di tiket ini sebagai fondasi semua tabel berikutnya.

### UI
- Mobile: kolom tunggal — logo + badge PORTAL RESMI + nama sekolah, card form (label, ikon kiri, toggle lihat password), tombol Masuk penuh, card bantuan, banner periode aktif, footer copyright.
- Desktop: split — form di kiri, panel kanan berisi headline + kartu pratinjau + copyright; error tampil sebagai banner di atas form.
- Halaman Pengaturan: satu form dua card section (Profil Sekolah; Hari & Jam) + tombol Simpan; preview logo; notifikasi sukses/gagal; error validasi inline di bawah field.
- Tabel Pengguna (kontrak DataTables): kolom Nama, Username, Email, Peran, Status, Aksi (Edit, Reset password, Aktif/Nonaktif); search bawaan; tabel selalu dirender — kosong → pesan emptyTable DataTables di dalam tabel (pola siakad-sd).
- Form pengguna: grup Akun (nama, username, email, peran/tipe) + Kredensial (password + konfirmasi, wajib saat buat, opsional saat edit).

### Matriks peran
- Admin: penuh (pengaturan + kelola akun + reset password).
- Guru Kelas, Guru Mapel, Orang Tua: ganti password + lihat profil sendiri saja; rute pengaturan dan kelola akun → 403.

### Flag terbuka (diputus di tiket lain)
- Template desktop menampilkan "Bobot Penilaian Otomatis Formatif 40% / Sumatif 60%" — bertentangan dengan keputusan sumatif-only dari riset; diputus saat detailing tiket 07.
- Template memuat dashboard Kepala Sekolah — diasumsikan Kepala Sekolah memakai akun Admin (tidak ada peran ke-5); koreksi bila keliru.
