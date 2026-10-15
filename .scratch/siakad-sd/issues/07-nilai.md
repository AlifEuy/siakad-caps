# 07: Nilai Formatif-Sumatif (Sumatif-Only)

**What to build:** Input nilai formatif dan sumatif yang terpisah, dengan nilai akhir diagregasi hanya dari sumatif sehingga formatif tercatat untuk pembinaan tanpa memengaruhi Rapor.

**Blocked by:** 02 (Data Master Akademik), 06 (TP dan KKTP).

**Status:** ready-for-agent

- [ ] Guru bisa menginput nilai formatif dan sumatif per TP secara terpisah
- [ ] Nilai akhir hanya memakai sumatif; mengisi formatif tidak mengubah nilai akhir

## Detail perilaku & UI

Referensi UI: `docs/templates/.../penilaian_siswa_siakad_sd*` (diputus ronde ini: bobot Formatif 40%/Sumatif 60% di template DIHAPUS mengikuti riset PPA; Impor Excel DITUNDA ke tiket tersendiri) + token `my_design_system/DESIGN.md`.

### Perilaku
- Input per siswa per TP: nilai Formatif dan Sumatif terpisah; Nilai Akhir = Sumatif saja; formatif hanya tampil di tab Leger Pantauan Formatif untuk pembinaan dan tidak memengaruhi apa pun.
- Ambang numerik per TP ditetapkan Guru (mis. 70) berdampingan rubrik 4 level tiket 06; status Tuntas/Remedial dari Sumatif vs ambang; nilai 0–100.
- Deskripsi capaian per siswa dibuat otomatis dari level rubrik, bisa diedit manual + regenerasi; Isi Cepat untuk pengisian massal satu nilai.
- Kunci Nilai: tanggal kunci per Semester oleh Admin; setelah itu Guru read-only, Admin bisa buka. Nilai TP tanpa ambang atau siswa tanpa nilai → badge Belum Diisi, tidak ikut agregasi.
- Skala tetap; Impor Excel di luar tiket ini.

### UI
- Selektor Mapel → Rombel → TP; bar info (ambang KKTP, tanggal kunci, status hitung); tab Input Nilai / Leger Formatif; search nama/NIS + chip (Semua, Remedial, Belum Lengkap).
- Tabel desktop (No, Nama + NIS, Formatif, Sumatif, Nilai Akhir berwarna, Deskripsi) + panel kanan (donat keterisian, daftar belum diisi + Isi Langsung, distribusi per level, panduan narasi).
- Mobile: card list (nama + NIS + badge, tiga sel nilai + deskripsi + aksi) + bar Simpan bawah + bottom-nav.

### Matriks peran
- Guru (mapel yang diampu): input nilai mapelnya. Admin: tetapkan tanggal kunci + buka + input. Orang Tua: 403 (nilai anak di portal tiket 11).
