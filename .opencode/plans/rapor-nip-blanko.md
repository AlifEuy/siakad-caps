# Rapor: Baris NIP Wali & Kepala Selalu Tampil (titik-titik bila kosong)

## Konteks
- NIP wali saat ini hanya tampil bila `users.nip` terisi (`rapor/pdf.blade.php:128`, `pdf_p5.blade.php:83`); data dev semua guru `nip = null` → baris kosong.
- Keputusan user: **selalu tampilkan baris `NIP …`**; bila kosong pakai titik-titik `NIP ....................` (blanko siap tulis tangan), wali & kepala.
- Sekaligus rapikan pola ternary wali: pindahkan `wali->nip` ke `RaporData` sebagai `nip_wali` (konsisten dengan `nip_kepala`).

## Perubahan
1. `app/Queries/RaporData.php::pengesahan()`: tambah `'nip_wali' => $siswa->rombel->wali?->nip` (setelah `'wali'`).
2. `resources/views/rapor/pdf.blade.php`:
   - Wali (:128): `{{ $laporan['pengesahan']['nip_wali'] ? 'NIP '.$laporan['pengesahan']['nip_wali'] : 'NIP ....................' }}`
   - Kepala (:129): `{{ $laporan['pengesahan']['nip_kepala'] ? 'NIP '.$laporan['pengesahan']['nip_kepala'] : 'NIP ....................' }}`
3. `resources/views/rapor/pdf_p5.blade.php`: dua perubahan sama (:83 wali, :84 kepala).
4. `resources/views/rapor/show.blade.php:106` (layar, bukan cetak): tetap kondisional — jangan tampilkan titik-titik di ringkasan layar.

## Test
- `tests/Feature/RaporTest.php` test 'pdf rapor memuat baris kop dinas…':
  - Wali factory tanpa NIP → assert `->toContain('NIP ....................')` pada html & htmlP5 (fallback).
  - Lalu `$this->wali->update(['nip' => '198001012005011002'])`, render ulang, assert `->toContain('NIP 198001012005011002')` (jalur terisi).

## Verifikasi
1. `php artisan view:clear`
2. `php artisan test --filter="RaporTest|PengaturanTest"` → lalu `php artisan test` (full)
3. `vendor\bin\pint.bat --test app\Queries\RaporData.php tests\Feature\RaporTest.php`
