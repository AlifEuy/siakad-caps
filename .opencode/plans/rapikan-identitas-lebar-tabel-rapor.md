# Identitas Tanpa Tabel: Label Rata Kiri | Titik Dua Sejajar | Value Dekat

## Tujuan
Bagian identitas **bukan tabel** lagi, tapi tetap:
- label rata kiri,
- titik dua sejajar vertikal,
- value langsung dekat setelah titik dua.

```
Nama       : Andi Ahmad
NIS / NISN : 001 / 002
Kelas      : 4A
```

## Rancangan

### 1. PDF — `resources/views/rapor/pdf.blade.php` (baris 63-68) & `pdf_p5.blade.php` (baris 62-67)
Ganti `<table class="isi biodata">…</table>` dengan blok `div` + `inline-block` (dompdf tidak mendukung grid/flex modern):

```blade
<div class="biodata">
    <div class="baris"><span class="label">Nama</span><span class="titik">:</span><span class="nilai"><strong>{{ $laporan['siswa']->nama }}</strong></span></div>
    <div class="baris"><span class="label">NIS / NISN</span><span class="titik">:</span><span class="nilai">{{ $laporan['siswa']->nis }} / {{ $laporan['siswa']->nisn ?? '—' }}</span></div>
    <div class="baris"><span class="label">Kelas</span><span class="titik">:</span><span class="nilai">{{ $laporan['rombel']->nama }} (tingkat {{ $laporan['rombel']->tingkat }})</span></div>
</div>
```

CSS: hapus `table.biodata td { … }`, tambahkan:

```css
.biodata { margin: 2px 0 4px 6px; }
.biodata .baris { margin-bottom: 2px; }
.biodata .label { display: inline-block; width: 76px; }
.biodata .titik { display: inline-block; width: 10px; }
```

- Kolom label tetap 76px (cukup untuk `NIS / NISN` pada 12px) → label rata kiri, titik dua sejajar, value mulai ±86px (tidak jauh).
- Bila dompdf ternyata tidak menerapkan `inline-block`, fallback: `.baris { display: table; }` + `.label/.titik/.nilai { display: table-cell; }` dengan lebar sama (dicoba saat implementasi, pilih yang render benar).

### 2. Layar — `resources/views/rapor/show.blade.php` (baris 22-29)
Ganti tabel identitas dengan grid (bukan tabel):

```blade
<div class="grid grid-cols-[max-content_auto_1fr] gap-x-2 gap-y-1 px-4 py-3 text-sm text-on-surface">
    <span class="text-on-surface-variant">Nama</span><span class="text-on-surface-variant">:</span><span><strong>{{ $laporan['siswa']->nama }}</strong></span>
    <span class="text-on-surface-variant">NIS / NISN</span><span class="text-on-surface-variant">:</span><span>{{ $laporan['siswa']->nis }} / {{ $laporan['siswa']->nisn ?? '—' }}</span>
    <span class="text-on-surface-variant">Kelas / Fase</span><span class="text-on-surface-variant">:</span><span>{{ $laporan['rombel']->nama }} (tingkat {{ $laporan['rombel']->tingkat }})</span>
    <span class="text-on-surface-variant">Semester</span><span class="text-on-surface-variant">:</span><span>{{ $laporan['tahun']->nama }} — {{ ucfirst($laporan['tahun']->semester) }}</span>
</div>
```

- `max-content` = selebar label terpanjang → jarak label→titik dua minimal, titik dua sejajar, value dekat.
- Wrapper card/border di sekitarnya tetap seperti sekarang.

### 3. Test — `tests/Feature/RaporTest.php`
Ubah assertion identitas PDF:
- `'Nama : <strong>'` → `'<span class="label">Nama</span><span class="titik">:</span>'`
- `'NIS / NISN :'` → `'<span class="label">NIS / NISN</span><span class="titik">:</span>'`
- Pertahankan assertion lebar tabel B/C (`width: 33%` / `width: 12%`) yang sudah ditambahkan.

## Status bagian lain
- Lebar tabel B & C **sudah diterapkan**: PDF `class="isi rincian"` + `5% | 33% | 12% | 50%`; layar `table-fixed`, kolom pertama `w-[33%]`, Predikat `w-20` (dari `w-32`). Belum diverifikasi (test run terakhir dibatalkan).

## Verifikasi
1. `php artisan view:clear`
2. `php artisan test --filter="RaporTest|PortalOrtuTest"` → `php artisan test`
3. `vendor\bin\pint.bat --test tests\Feature\RaporTest.php`
4. Cek visual pratinjau PDF (A4 & F4) + layar detail rapor: titik dua sejajar, label rata kiri, value dekat, tabel B/C sejajar.
