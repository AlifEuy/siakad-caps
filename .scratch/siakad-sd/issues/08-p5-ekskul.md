# 08: P5, Ekstrakurikuler, dan Catatan Wali

**What to build:** Penilaian projek P5 (6 tema SD, skala MB/SB/BSH/SAB), nilai ekstrakurikuler kualitatif (Pramuka wajib + pilihan), dan catatan wali per Siswa per Semester.

**Blocked by:** 02 (Data Master Akademik).

**Status:** ready-for-agent

- [ ] Guru bisa menilai projek P5 dan ekstrakurikuler serta menulis catatan wali
- [ ] Nilai P5, ekstrakurikuler, dan catatan wali muncul sebagai bagian Rapor

## Detail perilaku & UI

Referensi UI: pola admin (`admin_ppdb_siakad_sd*`) + token `my_design_system/DESIGN.md`. Tanpa template dedicated.

### Perilaku
- Projek P5 per Semester: 2–3 projek/tahun, tema dipilih dari 6 tema SD; nilai per siswa per projek MB/SB/BSH/SAB + deskripsi singkat. Rapor P5 terpisah dicetak di tiket 09.
- Ekstrakurikuler: Pramuka tersedia default sebagai wajib + tambah pilihan; nilai kualitatif (predikat + deskripsi) per siswa per semester.
- Catatan Wali: satu teks per siswa per semester oleh Guru Kelas; peringatan bila kosong saat rapor difinalkan (finalisasi tetap mungkin — diputus di tiket 09).

### UI
- Daftar projek per semester (tema, periode, progres keterisian) → halaman nilai per projek (daftar siswa × predikat + deskripsi, search + chip).
- Ekskul: list kegiatan + nilai per siswa. Catatan: textarea per siswa dalam daftar Rombel + badge sudah/belum.

### Matriks peran
- Guru Kelas: P5 + ekskul + catatan Rombelnya. Guru Mapel/pembina terkait: nilai bagiannya. Admin: penuh. Orang Tua: 403.
