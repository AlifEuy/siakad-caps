# PPDB — Responsive Desktop/Tablet + Verifikasi & Perbaikan Berkas

## Tujuan
1. Semua halaman PPDB publik punya tampilan desktop/tablet: top nav di ≥md, hamburger menu di mobile (bottom nav dihapus).
2. Admin bisa melihat isi berkas (KK, Akta, Foto), menilai **sesuai / tidak sesuai per berkas** beserta catatan.
3. Bila ada berkas tidak sesuai → status `perlu_perbaikan`; pelamar bisa unggah ulang hanya berkas yang ditolak (berkas lama ditimpa), lalu kembali ke antrean verifikasi.

---

## Bagian A — Responsive PPDB Publik

### 1. `resources/views/components/ppdb-layout.blade.php`
- Header: `max-w-xl` → `max-w-6xl`; tambah nav desktop `hidden md:flex` (Beranda, Alur, Daftar, Status, Bantuan) + CTA "Cek Status".
- Mobile: tombol hamburger `md:hidden` (`aria-label="Buka menu"`, `aria-expanded`) + panel dropdown Alpine `x-data="{ menu: false }"`, `x-show`/`x-transition`, tutup dengan Escape & klik luar. Menu mobile berisi 5 tautan (pengganti bottom nav).
- Hapus `<nav>` fixed bottom. `main` padding bawah `pb-28` → `pb-12`.
- `@yield('lebar', 'max-w-xl')` tetap; tiap halaman set kelas responsif.

### 2. Per halaman
- **beranda**: `max-w-xl md:max-w-5xl`; hero + kartu ketersediaan jadi `md:grid-cols-2` (teks kiri, kartu kanan); CTA `md:w-auto md:px-8`; kartu kuota tetap 3 kolom.
- **alur**: `max-w-xl md:max-w-3xl`; daftar tahap `md:grid md:grid-cols-2 md:gap-4` (4 kartu).
- **bantuan**: `max-w-xl md:max-w-2xl`; kartu kontak + catatan jam layanan `md:grid-cols-2`.
- **daftar**: tetap `max-w-4xl`; padding form `p-6 sm:p-8`; grid `lg:grid-cols-5` dipertahankan.
- **status**: `max-w-xl md:max-w-5xl`; saat ada hasil → `lg:grid-cols-5` (form 2 kolom, hasil 3 kolom); tanpa hasil tetap 1 kolom.
- **sukses**: `max-w-xl md:max-w-3xl`; ringkasan + tombol aksi `md:grid-cols-2`.
- **tutup**: `max-w-xl md:max-w-lg` (tetap kartu tengah).
- Perbaiki bug penutup komponen `</x-ppdb.layout>` → `</x-ppdb-layout>` di `ppdb/status.blade.php:76`.

---

## Bagian B — Skema & Model

### 3. Migrasi baru `database/migrations/2026_11_02_xxxx_tambah_verifikasi_berkas_ke_ppdb_pendaftar.php`
- `verif_kk`, `verif_akta`, `verif_foto` string(20) default `menunggu` (nilai: `menunggu|sesuai|tidak_sesuai`).
- `catatan_kk`, `catatan_akta`, `catatan_foto` text nullable.
- Backfill di `up()`: pendaftar dengan status `terverifikasi|lolos|cadangan|daftar_ulang` → ketiga `verif_*` = `sesuai` (data lama dianggap sudah diverifikasi).
- `down()`: drop 6 kolom.

### 4. `app/Models/Pendaftar.php`
- Konstanta: `STATUS_PERBAIKAN = 'perlu_perbaikan'`, `VERIF_MENUNGGU/SESUAI/TIDAK = 'menunggu'/'sesuai'/'tidak_sesuai'`.
- `$fillable` + 6 kolom baru.
- Helper `berkas(): array` → 3 item `['jenis','label','path','verif','catatan']`.
- Helper `semuaBerkasSesuai(): bool`, `adaBerkasTidakSesuai(): bool`, `berkasPerluDiperbaiki(): array` (jenis dengan status `tidak_sesuai` atau path kosong).

### 4b. Kebijakan pas foto — tetap wajib, dikompres WebP
Keputusan: foto tetap ada (berguna untuk data siswa/kartu pelajar nanti), tapi hemat storage.
- Action baru `app/Actions/Ppdb/SimpanBerkas.php` (mengikuti pola `app/Actions/Ppdb/*`):
  - `dok_foto`: decode dengan GD → skala maks sisi 800px → latar putih untuk PNG transparan → `imagewebp($img, null, 80)` → simpan `ppdb/{id}/{random}.webp` (±100–200 KB, dari maks 2 MB).
  - `dok_kk` / `dok_akta`: disimpan apa adanya (PDF/JPG/PNG, maks 4 MB) — dokumen resmi tidak diubah ke WebP.
  - Fallback: bila GD/`imagewebp` tidak tersedia atau decode gagal, simpan file asli via `store()` (validasi tetap `image`).
  - Exif orientation JPEG dihormati bila `exif_read_data` tersedia (opsional, kalau sederhana).
- Dipakai di `PendaftaranController@simpanLangkah3` dan alur unggah ulang (Bagian D).
- Hint form diperbarui: "Pas Foto 3×4 (JPG/PNG, maks 2 MB — otomatis dikompres)".
- File lama (3 berkas yang sudah ada) tidak dimigrasi; biarkan apa adanya.
- Test: unggah foto → path berakhiran `.webp` dan file ada di disk (`Storage::fake`), KK/Akta tetap ekstensi aslinya.

### 4c. Semua unggahan gambar lain → WebP (logo sekolah)
Audit: satu-satunya unggahan gambar lain di aplikasi adalah **logo sekolah** (`PengaturanRequest` → `PengaturanController@update`, `store('logo','public')`). Tidak ada avatar/profil gambar lain.
- Action umum `app/Actions/Gambar/SimpanGambarWebp.php`:
  - `handle(UploadedFile $file, string $folder, int $maksSisi = 800, int $kualitas = 80, bool $pertahankanTransparansi = false): string`
  - decode GD → skala proporsional (tanpa memperbesar) → PNG transparan dipertahankan (logo), foto diberi latar putih → `imagewebp` → simpan `{folder}/{random}.webp`.
  - fallback: simpan asli bila GD/gagal decode.
- Logo: folder `logo/`, maks sisi 512px, kualitas 90, transparansi dipertahankan; hapus file logo lama setelah sukses simpan.
- `PengaturanRequest`: rule `logo` → `['nullable','image','mimes:png,jpg,jpeg,webp','max:2048']`; hint "PNG/JPG/WebP, maks 2 MB — otomatis dikompres".
- Kompatibilitas PDF rapor: dompdf v3.1.6 mendukung WebP (dikonversi internal ke PNG via GD, transparansi aman) — sudah diverifikasi di `vendor/dompdf/.../Adapter/CPDF.php`. Logo lama berformat PNG tetap bisa dipakai (tidak perlu migrasi).
- Test: unggah logo → `logo_path` berakhiran `.webp`, file lama terhapus, halaman pengaturan & login menampilkan logo, rapor tetap ter-generate.



---

## Bagian C — Admin: Lihat & Verifikasi Berkas

### 5. Route (`routes/web.php`, grup admin)
- `GET /admin/ppdb-pendaftar/{pendaftar}/berkas/{jenis}` → `PendaftarController@berkas`, name `admin.ppdb-pendaftar.berkas`, batasi `jenis` (`in:kk,akta,foto`).
- `PATCH /admin/ppdb-pendaftar/{pendaftar}/berkas` → `PendaftarController@simpanBerkas`, name `admin.ppdb-pendaftar.berkas.simpan`.

### 6. `app/Http/Controllers/Admin/PendaftarController.php`
- `berkas(Pendaftar, string $jenis, Request)`: validasi jenis → ambil path; `abort_unless` file ada (404); `Storage::disk('public')->response($path, null, ['Content-Disposition' => 'inline'])`; `?unduh=1` → `->download()`. Tidak memakai URL publik langsung.
- `simpanBerkas(Request, Pendaftar)`: hanya status `menunggu_verifikasi`; validasi:
  - `verif.{kk,akta,foto}` required `in:sesuai,tidak_sesuai`
  - `catatan.{...}` nullable string max:500 + `required_if` bila `tidak_sesuai`
  - update 6 kolom; redirect back `status=berkas-disimpan`.
- `verifikasi()`: radio jadi `terverifikasi | perlu_perbaikan | ditolak`.
  - `terverifikasi`: tolak bila bukan `semuaBerkasSesuai()` (error `hasil`).
  - `perlu_perbaikan`: wajib `adaBerkasTidakSesuai()`; status → `perlu_perbaikan`; `catatan_verifikasi` = ringkasan "Perbaiki: Akta, Foto" (atau catatan admin).
  - `ditolak`: seperti sekarang (wajib catatan).

### 7. `resources/views/admin/ppdb-pendaftar/show.blade.php`
- Kartu baru **"Berkas Pendaftar"** di kolom kiri (di bawah data): 3 kartu berkas
  - preview: gambar → `<img>`; PDF → `<iframe class="h-64">`; jika kosong → badge "Belum diunggah".
  - tombol "Lihat" (route, `target="_blank"`) + "Unduh" (`?unduh=1`).
  - status badge (`menunggu/sesuai/tidak_sesuai`) + catatan.
- Form "Simpan Verifikasi Berkas" (satu form, 3 berkas): radio Sesuai/Tidak sesuai + textarea catatan per berkas, tombol simpan.
- Form verifikasi akhir: 3 pilihan (Terima / Minta Perbaikan / Tolak); tombol Terima disabled + hint bila belum semua sesuai.
- (Opsional kecil) `admin/ppdb-pendaftar/index.blade.php`: tampilkan label status yang ramah, termasuk "Perlu Perbaikan".

---

## Bagian D — Publik: Perbaikan Berkas

### 8. Route (`routes/web.php`, grup `ppdb.`)
- `GET /ppdb/perbaikan` → `PendaftaranController@formPerbaikan` (`ppdb.perbaikan`).
- `POST /ppdb/perbaikan` → `cariPerbaikan` (`ppdb.perbaikan.cari`): validasi `nik` (digits:16) + `tanggal_lahir`; cari status `perlu_perbaikan`; simpan `session('ppdb_perbaikan_id')`; redirect `/ppdb/perbaikan/berkas`.
- `GET /ppdb/perbaikan/berkas` → `formBerkasPerbaikan` (`ppdb.perbaikan.berkas`).
- `POST /ppdb/perbaikan/berkas` → `simpanBerkasPerbaikan` (`ppdb.perbaikan.simpan`).

### 9. `PendaftaranController`
- `pendaftarPerbaikan()` helper: session id + status `perlu_perbaikan`; jika tidak valid → 403/redirect.
- Form perbaikan hanya menampilkan input file untuk berkas `tidak_sesuai`/kosong; berkas yang sudah sesuai ditampilkan "Sudah sesuai".
- Simpan: validasi file (sama seperti langkah 3), hapus path lama (`Storage::disk('public')->delete`), simpan baru, set `verif_*` = `menunggu`, `catatan_*` = null; setelah semua berkas yang diminta terganti → status `menunggu_verifikasi`, `catatan_verifikasi` = null, forget session, redirect ke halaman sukses/perbaikan dengan pesan.
- `resources/views/ppdb/perbaikan.blade.php` + `perbaikan-berkas.blade.php` (pakai layout PPDB yang baru, responsif).

### 10. `ppdb/status.blade.php` + `StatusController`
- Tambah label `perlu_perbaikan` → "Berkas perlu diperbaiki — lihat catatan".
- Tampilkan daftar 3 berkas + status/catatan di kartu hasil; jika `perlu_perbaikan` tampilkan tombol "Perbaiki Berkas" → `route('ppdb.perbaikan')`.
- `tahapan()`: `perlu_perbaikan` → level 1 (kembali ke verifikasi).

---

## Bagian F — Foto Siswa & Halaman Detail

### 11. Migrasi & model
- Migrasi baru `..._tambah_kolom_foto_ke_tabel_siswa.php`: `foto` string nullable setelah `alamat`.
- `Siswa::$fillable` += `foto`.

### 12. Sumber foto siswa
- PPDB daftar ulang (`Admin\PendaftarController@daftarUlang`): `Siswa::create([... 'foto' => $pendaftar->dok_foto])` — memakai file yang sama (tanpa duplikasi byte/storage).
- Admin siswa (`SiswaRequest` + `SiswaController@store/@update`): input `foto` opsional (`image|mimes:png,jpg,jpeg,webp|max:2048`), dikompres WebP via `SimpanGambarWebp` (folder `siswa/`, maks sisi 600px, latar putih).
  - Update: hapus file lama **hanya** bila path berawalan `siswa/` (path PPDB dipakai bersama, jangan dihapus); sediakan checkbox "Hapus foto".
  - `HapusSiswa`: hapus file foto bila path berawalan `siswa/` (file PPDB tidak dihapus).
- Import Excel tidak berubah (tanpa foto).

### 13. Tampilan foto siswa
- Route baru `GET /admin/siswa/{siswa}` → `SiswaController@show`, name `admin.siswa.show` (di grup admin).
- View baru `admin/siswa/show.blade.php`: kartu identitas dengan foto besar (fallback inisial), NIS/NISN, JK, tanggal lahir, alamat, rombel + tahun ajaran, status, data orang tua; tombol Edit & Kembali.
- `admin/siswa/_table.blade.php`: kolom Nama menampilkan avatar 32px (foto atau inisial) + tautan ke detail; tambah aksi ikon `visibility`.
- `admin/siswa/edit.blade.php`: tampilkan foto saat ini, input ganti foto, checkbox hapus foto.
- `created`/`create.blade.php`: input unggah foto opsional.

---

## Bagian E — Test (Pest)

- **AdminPpdbTest**
  - Halaman detail menampilkan 3 label berkas (+ status), dan `assertSee(route lihat)`.
  - Route berkas menyajikan file inline (`Storage::fake('public')`, buat file; assert 200 + header `inline`), `?unduh=1` → `attachment`; file kosong → 404; guru → 403.
  - Simpan verifikasi berkas: catatan wajib saat `tidak_sesuai`; tersimpan.
  - Terima ditolak bila ada berkas `tidak_sesuai`; "Minta Perbaikan" set status `perlu_perbaikan` + ringkasan catatan.
  - Sesuaikan test lama "admin bisa verifikasi terima dan tolak": isi `verif_* = sesuai` dulu.
- **PendaftaranTest / test baru**
  - Lookup perbaikan salah NIK/tgl → error; benar → halaman berkas.
  - Unggah ulang hanya berkas ditolak: file lama terhapus, file baru ada, `verif` kembali `menunggu`, status `menunggu_verifikasi`.
  - Status page menampilkan catatan berkas + tombol perbaikan.
- **Responsive**: assert halaman publik utama berisi elemen nav desktop & hamburger (`aria-label="Buka menu"`, `hidden md:flex`), serta tidak ada bottom nav (`fixed bottom-0`).
- **Kompresi foto**: foto tersimpan `.webp` + `Storage::assertExists`; KK/Akta ekstensi asli; foto diganti saat unggah ulang → file lama terhapus.
- **Logo WebP**: unggah logo → `logo_path` berakhiran `.webp`, file lama terhapus; `PengaturanTest` diperbarui; halaman login/pengaturan & PDF rapor tetap jalan.
- **Siswa + foto**
  - Daftar ulang PPDB: `siswa.foto` = `pendaftar.dok_foto`.
  - Create/update siswa dengan foto: path `.webp`; ganti foto → file lama terhapus; `HapusSiswa` menghapus file `siswa/`.
  - `GET /admin/siswa/{siswa}` menampilkan foto/nama/rombel; guru & ortu → 403; avatar/inisial muncul di tabel index.

## Verifikasi
1. `php artisan migrate`
2. `php artisan view:clear`
3. `php artisan test --filter="Ppdb"` → `php artisan test`
4. `vendor\bin\pint.bat --test` pada file yang diubah
5. Cek visual: mobile (<md) hamburger, tablet/desktop (md/lg) top nav; detail admin menampilkan & memutar berkas; alur perbaikan end-to-end; foto siswa pada detail/tabel/edit; logo WebP tampil di halaman & PDF rapor.

## Catatan
- Berkas masih disimpan di disk `public` (sudah ada `public/storage/ppdb`). Akses admin lewat route terautentikasi, tetapi file tetap bisa diakses publik bila URL diketahui. Pindah ke disk privat dicatat sebagai peningkatan terpisah (perlu migrasi file lama).
- Format berkas diterima tetap: KK/Akta PDF/JPG/PNG maks 4 MB, Foto JPG/PNG maks 2 MB (dikompres otomatis ke WebP).
- Logo lama (PNG/JPG) tetap berfungsi tanpa migrasi; hanya unggahan baru yang otomatis WebP.
- Foto siswa dari PPDB memakai path file yang sama dengan `dok_foto` (hemat penyimpanan). Menghapus data PPDB tidak menghapus foto siswa selama alur hapus hanya menyentuh path berawalan `siswa/`.
