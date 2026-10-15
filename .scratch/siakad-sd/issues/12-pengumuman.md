# 12: Pengumuman

**What to build:** Admin memposting Pengumuman resmi yang bisa dibaca Guru Kelas, Guru Mapel, dan Orang Tua di dalam aplikasi.

**Blocked by:** 01 (Pengaturan Sekolah dan Auth 4 Peran).

**Status:** ready-for-agent

- [ ] Admin bisa memposting Pengumuman
- [ ] Guru dan Orang Tua bisa membaca Pengumuman yang ditujukan untuk mereka

## Detail perilaku & UI

Referensi UI: section pengumuman di template lain + pola admin + token `my_design_system/DESIGN.md`. Tanpa template dedicated.

### Perilaku
- Admin CRUD pengumuman: judul, isi (teks + format dasar), target (Semua/Guru/Orang Tua), tanggal tayang opsional (terjadwal), sematkan (pin) opsional. Hapus permanen via konfirmasi (tanpa arsip — diputus ronde ini).
- Hanya untuk yang login (tanpa pengumuman publik); tampil di dashboard peran sesuai target + halaman daftar + portal Ortu, urut pin lalu terbaru. Tanpa tracking baca.

### UI
- Admin: tabel DataTables (Judul, Target, Tayang, Pin, Aksi) + form (target select, tayang datetime, pin checkbox).
- Pembaca: card list + halaman baca; badge pin; kosong → paragraf teks.

### Matriks peran
- Admin: penuh. Guru Kelas/Mapel dan Orang Tua: baca sesuai target; di luar target → tidak tampil.
