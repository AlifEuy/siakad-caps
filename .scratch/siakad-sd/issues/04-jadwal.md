# 04: Jadwal Mingguan per Rombel

**What to build:** Penyusunan Jadwal mingguan per Rombel (hari aktif, jam, mapel, pengajar) dengan penolakan otomatis untuk hari libur mingguan.

**Blocked by:** 02 (Data Master Akademik).

**Status:** resolved

## Jawaban
- Tabel jadwal + unik ganda (slot rombel & slot pengajar per periode) + validasi libur/mapel-tingkat/peran pengajar.
- Otorisasi: admin penuh; guru kelas rombelnya; mapel read-only; ortu 403 (middleware + cek ganda).
- Grid mingguan desktop + list harian mobile + form 60/40; terverifikasi browser.
- Suite 04 hijau (7 test), Pint bersih.

- [ ] Jadwal mingguan per Rombel bisa disusun dan dilihat Guru
- [ ] Jadwal di hari libur mingguan ditolak dan tidak bisa disimpan

## Detail perilaku & UI

Referensi UI: pola admin (`admin_ppdb_siakad_sd*`) + token `my_design_system/DESIGN.md`. Tidak ada template jadwal dedicated.

### Perilaku
- Jadwal per Rombel per periode aktif (baris Tahun Ajaran hasil gabung ADR-0001; Detail awal menyebut Semester — digantikan periode).
- Tiap baris = hari + rentang jam mulai–selesai + jenis (Mapel/Ngaji/Upacara/Istirahat) + mapel & pengajar (wajib kecuali Istirahat tanpa keduanya; Mapel wajib bermapel).
- Aturan bentrok: rentang tumpang tindih dalam satu Rombel ditolak; pengajar yang sama tumpang tindih ditolak; hari libur mingguan ditolak; mapel ikut tingkat (khusus jenis Mapel).

### UI
- Tampilan utama grid mingguan per Rombel (kolom hari aktif, baris jam; sel berisi mapel + pengajar); tambah/ubah via form (hari, jam, mapel terfilter tingkat, pengajar); Rombel dipilih via selektor.
- Mobile: list per hari dengan tab/chip pilih hari, bukan grid.
- Bentrok/hari libur → pesan inline di form, data tidak tersimpan; Rombel tanpa jadwal → state kosong + CTA Tambah.

### Matriks peran
- Admin (`/admin/jadwal`): penuh (satu-satunya yang menyusun jadwal). Guru Kelas & Guru Mapel (`/guru/jadwal`): read-only, tampilan dibedakan (wali: jadwal rombelnya; mapel: jadwal mengajarnya lintas rombel). Orang Tua: 403 (jadwal anak tampil di portal tiket 11, prefix `orang-tua/`).

### Revisi model (sesuai kebutuhan SD)
- Slot jam-ke seragam diganti rentang waktu fleksibel + jenis kegiatan (Ngaji 07–08, Mapel, Istirahat 15 mnt, Upacara) karena durasi tiap kegiatan berbeda dan pulang tiap tingkat beda.
