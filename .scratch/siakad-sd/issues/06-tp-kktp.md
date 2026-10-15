# 06: TP dan KKTP

**What to build:** Pengelolaan TP per mapel per fase (bebas format, mengacu CP) dan penetapan KKTP dengan rubrik 4 level per TP, tanpa ambang global.

**Blocked by:** 02 (Data Master Akademik).

**Status:** resolved

## Jawaban
- Tabel cp/tp/kktp; KKTP satu-per-TP (ambang 0–100 + rubrik 4 level); fase tervalidasi ke rentang mapel; CP admin-only, guru read-only.
- Arsitektur ikut skill opencode: controller tipis + `SimpanTp` Action (transaksi) dipakai admin & guru.
- Diketahui: guard hapus-TP-bernilai menyusul di tiket 07 (tabel nilai belum ada).
- Suite 06 hijau (9 test), Pint bersih.

- [ ] Guru bisa mengelola TP per mapel per fase dan KKTP + rubrik per TP
- [ ] Tidak ada validasi KKM/ambang global di mana pun

## Detail perilaku & UI

Referensi UI: pola admin (`admin_ppdb_siakad_sd*`) + token `my_design_system/DESIGN.md`. Tidak ada template TP dedicated.

### Perilaku
- TP dikelola per mapel per fase (A/B/C): teks kompetensi + lingkup materi, bebas format dengan urut manual (tambah/susun ulang). CP fase tampil sebagai referensi read-only (dikelola Admin sekali dari dokumen BSKAP), bukan diketik per TP.
- KKTP per TP: rubrik 4 level (Perlu Bimbingan / Cukup / Baik / Sangat Baik) berupa deskripsi kalimat per level + ambang oleh Guru. Tidak ada angka minimum global di input mana pun.
- Hapus TP yang sudah punya nilai → ditolak dengan pesan.

### UI
- Halaman per mapel per fase: header (mapel, fase, kelas tercakup) + daftar TP (nomor urut, teks, badge jumlah penilaian) + Aksi (Edit, Hapus, Kelola KKTP); panel samping teks CP referensi.
- Form TP (kompetensi, lingkup materi) dan form KKTP (4 textarea level + ambang); error inline; kosong → paragraf + CTA.

### Matriks peran
- Guru Kelas (mapel yang diampu) dan Guru Mapel (mapelnya): kelola TP/KKTP. Admin: penuh + kelola CP referensi. Orang Tua: 403.
