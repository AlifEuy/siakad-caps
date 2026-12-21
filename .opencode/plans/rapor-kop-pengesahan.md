# Rapor: Baris Kop (Pemda + Dinas) & Pengesahan Sejajar

## Konteks
- Output rapor PDF ada 2: `resources/views/rapor/pdf.blade.php` (rapor nilai) & `resources/views/rapor/pdf_p5.blade.php` (rapor P5). Keduanya berbagi `@php($sekolah = $laporan['pengesahan']['sekolah'])` dari `Pengaturan::current()` (app/Queries/RaporData.php:157-168).
- Referensi (docs/research/kurikulum-merdeka-sd.md:326 koprofile "kop sekolah/pemda"; Tata Naskah Dinas BPK: `PEMERINTAH KOTA… / DINAS PENDIDIKAN… / SDN… / alamat`):
  1. Kop sekarang hanya logo + nama sekolah + alamat/NPSN → tambah baris atas **Pemerintah** & **Dinas Pendidikan** (2 field opsional di Pengaturan, dipilih user).
  2. Pengesahan: kolom tengah (Wali Kelas) diawali baris tanggal → label turun, tidak sejajar. Konvensi: tanggal menyertai penandatangan tertinggi di **kolom paling kanan (Kepala Sekolah)** — user menyetujui.

## Perubahan
### 1. Migration — kolom kop
- File baru `database/migrations/..._tambah_kolom_kop_ke_tabel_pengaturan.php`: `$table->string('pemerintah', 100)->nullable()` + `$table->string('dinas_pendidikan', 100)->nullable()` (after `hari_libur`), down: dropColumn both.

### 2. Model
- `app/Models/Pengaturan.php`: fillable += `pemerintah`, `dinas_pendidikan`.

### 3. Form admin pengaturan
- `resources/views/admin/pengaturan/show.blade.php`: di kartu Profil Sekolah, tambah pasangan kolom 2-tipis: input `pemerintah` (placeholder "cth: Pemerintah Kabupaten Sleman") & `dinas_pendidikan` (placeholder "cth: Dinas Pendidikan Kab. Sleman") + `x-input-error` pasangannya.

### 4. Validasi
- `app/Http/Requests/Admin/PengaturanRequest.php`: `'pemerintah' => ['nullable','string','max:60']`, `'dinas_pendidikan' => ['nullable','string','max:60']`.

### 5. Kop PDF (2 file)
- `rapor/pdf.blade.php` & `rapor/pdf_p5.blade.php` sel `.tengah`:
  - `@if ($sekolah->pemerintah) <div class="baris-kop">{{ $sekolah->pemerintah }}</div> @endif`
  - `@if ($sekolah->dinas_pendidikan) <div class="baris-kop baris-kop-dinas">{{ $sekolah->dinas_pendidikan }}</div> @endif`
  - CSS: `.baris-kop { font-size: 12px; font-weight: 600; text-transform: uppercase; }` dan `.baris-kop-dinas { font-size: 14px; font-weight: bold; }` (hierarki: pemda < dinas < nama sekolah 18px bold).

### 6. Pengesahan (2 file)
- `pdf.blade.php` (3 kolom):
  - Tengah: hapus `{{ $laporan['pengesahan']['tanggal'] }}<br>` → mulai `Wali Kelas<br>…`
  - Kanan: `{{ $laporan['pengesahan']['tanggal'] }}<br>Kepala Sekolah<br>…`
- `pdf_p5.blade.php` (2 kolom):
  - Kiri: hapus tanggal dari kolom Wali Kelas.
  - Kanan: `{ ... tanggal }<br>Kepala Sekolah<br>…`
- Label Orang Tua/Wali & Wali Kelas jadi sejajar baris 1; kepala label di bawah tanggal (konvensi naskah dinas).

### 7. Test
- `tests/Feature/Admin/PengaturanTest.php`: pada test utama 'admin bisa menyimpan pengaturan sekolah' tambahkan `pemerintah`/`dinas_pendidikan` di payload + expect tersimpan.

## Verifikasi
1. `php artisan migrate`
2. `php artisan view:clear` → `php artisan test --filter=PengaturanTest`
3. `php artisan test` (full, jaga regressi migrasi/model)
4. `vendor\bin\pint.bat --test app\Models\Pengaturan.php app\Http\Requests\Admin\PengaturanRequest.php database\migrations\... tests\Feature\Admin\PengaturanTest.php`
5. Cetak manual PDF rapor via rute rapor (opsional, user cek visual).
