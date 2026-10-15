# 11: Portal Orang Tua Multi-Anak

**What to build:** Portal Orang Tua read-only: pemilih anak aktif untuk yang punya lebih dari satu anak, tampilan status PPDB, Absensi, nilai, dan unduhan Rapor PDF khusus anak tertaut.

**Blocked by:** 03 (PPDB End-to-End), 05 (Absensi Harian dan Kunci Jam Pulang), 07 (Nilai Formatif-Sumatif), 09 (Rapor Merdeka dan PDF).

**Status:** ready-for-agent

- [ ] Orang Tua dengan lebih dari satu anak bisa berpindah anak dan seluruh tampilan mengikuti anak aktif
- [ ] Orang Tua hanya melihat data anaknya sendiri: status PPDB, absensi, nilai, rapor, pengumuman

## Detail perilaku & UI

Referensi UI: `docs/templates/.../portal_wali_murid_beranda*` (diputus ronde ini: tombol WhatsApp → teks kontak; tanpa pengajuan Pindah, tanpa dokumentasi foto, tanpa TTD digital/barcode; "KKM" dibaca sebagai ambang KKTP; Lihat Online = pratinjau PDF) + token `my_design_system/DESIGN.md`.

### Perilaku
- Beranda per anak aktif: pemilih anak (multi-anak) → identitas (nama, NIS, Rombel, wali kelas) + presensi hari ini + rekap semester H/S/I/A + nilai terbaru per mapel (nilai + predikat + deskripsi) + pengumuman + daftar rapor (Terbaru/Arsip) + unduh PDF + pratinjau di browser.
- Status PPDB tampil bila ada pendaftaran aktif milik akun ini. Semua tampilan mengikuti anak aktif; anak di luar tautan → 403/404.

### UI
- Mobile: pemilih anak horizontal, kartu identitas, kartu presensi hari ini, rekap 4 angka, list mapel (nilai + bar + deskripsi), pengumuman, rapor + Unduh, bottom-nav (Beranda, Nilai, Absensi, Rapor).
- Desktop: header sapaan + pemilih anak, tab (Beranda, Nilai & Perkembangan, Kehadiran, Buku Rapor), dua kolom (nilai + presensi/pengumuman/bantuan kontak).

### Matriks peran
- Orang Tua: read-only anak tertaut. Admin/Guru: portal → 403 (pakai halaman masing-masing).
