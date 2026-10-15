# 09: Rapor Merdeka dan PDF

**What to build:** Rapor Merdeka per Semester dengan 10 komponen normatif (nilai + deskripsi per mapel, P5 terpisah, ekstrakurikuler, ketidakhadiran S/I/A, catatan, status naik, pengesahan) yang bisa dicetak/diunduh sebagai PDF siap print dengan kop sekolah.

**Blocked by:** 05 (Absensi Harian dan Kunci Jam Pulang), 07 (Nilai Formatif-Sumatif), 08 (P5, Ekstrakurikuler, dan Catatan Wali).

**Status:** ready-for-agent

- [ ] Rapor per Siswa per Semester memuat seluruh komponen normatif termasuk P5 terpisah
- [ ] Rapor bisa dicetak/diunduh sebagai PDF A4/F4 dengan kop dan pengesahan

## Detail perilaku & UI

Referensi UI: pola admin (`admin_ppdb_siakad_sd*`) + token `my_design_system/DESIGN.md`. Tanpa template rapor.

### Perilaku
- Rapor per Siswa per Semester: 10 komponen (identitas, nilai + deskripsi per mapel, P5 terpisah, ekstrakurikuler, ketidakhadiran S/I/A dari Absensi, catatan wali, status naik, TTD ortu/wali/kepsek + NIP + stempel + tanggal).
- Finalisasi per Rombel oleh Guru Kelas → terkunci (Admin bisa buka). Finalisasi DIBLOKIR bila komponen wajib kosong, dengan daftar kekurangan per siswa + link Isi Langsung ke modul sumber (diputus ronde ini).
- Slot status naik diisi dari tiket 10 bila keputusannya sudah ada (rapor genap); rapor ganjil tanpa status naik.
- Unduh PDF A4/F4 berkop: per siswa + kolektif per Rombel sekaligus.

### UI
- Daftar Rombel + progres kelengkapan (checklist komponen per siswa, badge kurang) → pratinjau HTML per rapor → tombol Finalisasi + Unduh satuan/kolektif; blokir finalisasi tampil sebagai panel kekurangan.
- PDF mengikuti kop Pengaturan; mobile: pratinjau + unduh, tanpa grid kompleks.

### Matriks peran
- Guru Kelas: finalisasi + unduh Rombelnya. Admin: semua Rombel + buka kunci. Guru Mapel: 403. Orang Tua: unduh milik anak saja; halaman finalisasi → 403.
