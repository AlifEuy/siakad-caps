# Rapor: Pengesahan Sejajar + NIP Kepala Sekolah

## Konteks (revisi dari rapor-kop-pengesahan.md)
- Pengesahan sibut: tanggal dipindah ke kolom Kepala Sekolah malah membuat blok kepala turun 1 baris → tidak sejajar.
- Keputusan user: **tanggal = baris sendiri rata kanan di bawah heading "G. Pengesahan"** (sebelum tabel ttd) supaya ketiga kolom IDENTIK (label baris 1 → ruang ttd 64px → nama → NIP). Terapkan di `rapor/pdf.blade.php` (3 kolom) & `rapor/pdf_p5.blade.php` (2 kolom).
- Keputusan user: **tambah field NIP Kepala Sekolah** (riset docs/research/kurikulum-merdeka-sd.md:333 "TTD kepala sekolah (+ NIP)") — wali sudah punya NIP dari tabel users; kepala harus dari Pengaturan.

## Perubahan
1. **Migration** `database/migrations/..._tambah_nip_kepala_ke_tabel_pengaturan.php` (make:migration --table=pengaturan): `$table->string('nip_kepala_sekolah', 30)->nullable()->after('dinas_pendidikan');` down: dropColumn.
2. **Model** `app/Models/Pengaturan.php`: fillable += `nip_kepala_sekolah`.
3. **Validasi** `app/Http/Requests/Admin/PengaturanRequest.php`: `'nip_kepala_sekolah' => ['nullable', 'string', 'max:30']`.
4. **Form** `resources/views/admin/pengaturan/show.blade.php`: di dalam div kepala_sekolah, tambah label+input "NIP Kepala Sekolah" (inputmode numeric, cth "197012311994031001") + input-error.
5. **Data** `app/Queries/RaporData.php::pengesahan()` (line 157-168): tambah key `'nip_kepala' => $sekolah->nip_kepala_sekolah`.
6. **`rapor/pdf.blade.php`**:
   - CSS: `.ttd-tanggal { text-align: right; margin: 0 0 4px; }`
   - Markup: `<p class="ttd-tanggal">{ tanggal }</p>` tepat sebelum `<table class="ttd">`; kolom kanan jadi `Kepala Sekolah<br><br><div class="ruang"></div><br>( { kepala } )<br>{ nip_kepala ? 'NIP '.nip_kepala : '' }`.
7. **`rapor/pdf_p5.blade.php`**: sama — paragraph tanggal di atas tabel; kolom kepala + baris NIP.
8. **`rapor/show.blade.php:106`**: ringkasan pengesahan tambah ` (NIP x)` bila ada.

## Test
- `tests/Feature/Admin/PengaturanTest.php` test utama: payload += `nip_kepala_sekolah => '197012311994031001'`; expect toBe.
- `tests/Feature/RaporTest.php` test 'pdf rapor memuat baris kop dinas…' (update):
  - Pengaturan update += nip_kepala_sekolah.
  - toContain `<p class="ttd-tanggal">'.$tanggal.'</p>`, `<td>Kepala Sekolah<br>`, `'NIP 197012311994031001'`; tetap not->toContain `$tanggal.'<br>Wali Kelas'`; HAPUS assert lama `$tanggal.'<br>Kepala Sekolah'`.

## Verifikasi
1. `php artisan migrate`
2. `php artisan view:clear; php artisan test` (full, 242+ test)
3. `vendor\bin\pint.bat` pada file terdampak
4. (opsional) unduh PDF manual utk cek visual F4.
