# 02: Data Master Akademik

**What to build:** Pengelolaan Tahun Ajaran dan Semester (satu yang aktif), data Guru (Kelas vs Mapel), Rombel per tingkat dengan tepat satu Guru Kelas sebagai wali, mapel yang tervalidasi per tingkat (IPAS mulai kelas III, Inggris wajib III–VI), dan data Siswa.

**Blocked by:** 01 (Pengaturan Sekolah dan Auth 4 Peran).

**Status:** resolved

## Jawaban
- Tabel tahun_ajaran, semester, mapel (+MapelSeeder Merdeka), rombel, siswa; relasi dan helper aktif() berjalan di MySQL.
- Aturan ditegakkan: satu aktif eksklusif, wali tunggal per tahun, nama rombel unik, guard hapus berelasi, validasi Merdeka per tingkat, tautan ortu inline transaksional.
- Suite 02 hijau (27 test), Pint bersih, build sukses.

- [ ] Admin bisa mengelola Tahun Ajaran, Semester, Guru, Rombel, dan Siswa dalam satu periode aktif
- [ ] Tiap Rombel punya tepat satu Guru Kelas; mapel yang salah tingkat ditolak
- [ ] Seluruh modul memakai periode aktif yang sama

## Detail perilaku & UI

Referensi UI: pola admin dari `docs/templates/.../admin_ppdb_siakad_sd*` (kartu stat, search + chip filter, tabel desktop, card list + bottom-nav mobile) + token `my_design_system/DESIGN.md`. Tidak ada template master dedicated — struktur di bawah mengikuti pola tersebut.

### Perilaku
- Tahun Ajaran CRUD + tandai satu yang aktif; Semester Ganjil/Genap per tahun + satu yang aktif. Hapus periode yang sudah punya data transaksi (Siswa, Absensi, nilai) ditolak dengan pesan yang menyebut data penghambatnya.
- Guru satu form dengan akunnya: nama, username unik, email unik, NIP unik bila diisi, tipe Kelas/Mapel, password awal. Satu Guru tipe Kelas hanya boleh jadi wali satu Rombel per periode; Rombel wajib tepat satu wali.
- Rombel per Tahun Ajaran: tingkat 1–6, nama (1A/1B, unik per tingkat per tahun), wali, kapasitas. Hapus Rombel berisi Siswa ditolak.
- Siswa: NIS unik per sekolah, NISN unik 10 digit, nama, JK, tanggal lahir, alamat, status default Aktif; Ortu tertaut — pilih akun Ortu yang ada atau buat baru inline (satu form).
- Mapel bawaan Merdeka tervalidasi per tingkat (IPAS mulai kelas III; Inggris wajib III–VI; Koding & KA pilihan V–VI); Admin bisa tambah/ubah Muatan Lokal. Mapel salah tingkat ditolak di master maupun pemakaian (jadwal, nilai).
- Seluruh modul membaca periode aktif yang sama dari tiket 01/02.

### UI
- Tiap entitas satu halaman index: header + tombol Tambah, kartu ringkasan (mis. total Siswa + sebaran per tingkat; total Rombel per tingkat), search DataTables + chip filter (tingkat, status, tipe), tabel desktop dengan kolom + Aksi per baris (Detail, Edit, Hapus), hapus selalu via modal konfirmasi.
- Kolom tabel: Siswa (NIS, Nama, Rombel, JK, Status); Guru (Nama, NIP, Tipe, Rombel diwalikan/diajar); Rombel (Nama, Tingkat, Wali, Terisi/Kapasitas); Tahun Ajaran (Tahun, Semester aktif, Status, Aksi Aktifkan).
- Form dikelompokkan (Identitas; Akademik/Penempatan; Akun tertaut); error validasi inline di bawah field; index selalu render tabel (kosong → pesan emptyTable DataTables + CTA Tambah di judul card).
- Mobile: card list (inisial avatar + nama + badge status + aksi) + bottom-nav mengikuti pola `admin_ppdb`; tabel tidak di-scroll horizontal.
- Breadcrumb standar layout ("Beranda / {Menu} / {Aksi}") tampil di atas card; judul halaman tampil di topbar mengikuti menu aktif; form create/edit full-width (2 kolom, kartu info pendamping untuk form kecil).

### Matriks peran
- Admin: penuh atas semua master.
- Guru Kelas/Mapel: read-only atas Rombel yang diajar/diampu + Siswanya; ubah master → 403.
- Orang Tua: seluruh master → 403 (akses lewat portal tiket 11).
