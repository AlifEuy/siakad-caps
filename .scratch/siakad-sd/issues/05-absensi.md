# 05: Absensi Harian dan Kunci Jam Pulang

**What to build:** Input Absensi harian H/I/S/A oleh Guru Kelas per Rombel, penguncian otomatis setelah jam pulang default, pembukaan kunci oleh Admin untuk koreksi, dan rekap kehadiran.

**Blocked by:** 02 (Data Master Akademik).

**Status:** resolved

## Jawaban
- Tabel absensi + unlock + log; kunci jam pulang + libur + masa depan; default hadir; upsert per rombel.
- Sakit/Izin berbukti otomatis terverifikasi; rekap bulan + perhatian Alpa≥2 + riwayat log.
- UI template (tabel segmented + panel + mobile + preview + buka Admin); tombol aksi disembunyikan bila kosong.
- Suite 05 hijau (9 test), Pint bersih, browser OK.

- [ ] Guru Kelas bisa menginput Absensi harian per Rombel
- [ ] Lewat jam pulang default presensi terkunci dan penulisan ditolak; Admin bisa membuka kunci
- [ ] Rekap Absensi per bulan/semester tersedia

## Detail perilaku & UI

Referensi UI wajib: `docs/templates/.../absensi_harian_kelas_4a_siakad_sd` (desktop) dan `absensi_kelas_4a_siakad_sd` (mobile) + token `my_design_system/DESIGN.md`.

### Perilaku
- Satu halaman per Rombel per tanggal, default hari ini; tanggal lampau bisa diubah selama belum terkunci; tanggal masa depan dan hari libur mingguan tidak bisa diisi.
- Status per Siswa H/I/S/A (default Hadir) + Tandai Semua Hadir; catatan per siswa; Sakit/Izin bisa dilampiri bukti (foto/scan, berbatas ukuran) yang menandai status "terverifikasi".
- Banner hitung mundur ke jam pulang default; tepat waktu → kunci otomatis: mode Preview read-only, tombol Simpan mati, penulisan ditolak.
- Wali Kelas (dan Admin) bisa mengunci manual lebih awal via tombol Kunci; Admin membuka via Buka Kunci. Kunci/buka saling menimpa (satu status aktif) dan tercatat di Riwayat Log. Tidak ada persetujuan berjenjang — Wali pemilik data, Admin pengendali kunci.
- Tombol WA template diganti teks nomor kontak Ortu (tanpa aksi) — di luar scope.
- Rekap: kartu stat H/S/I/A + donat kehadiran + daftar Perlu Perhatian (mis. Alpa ke-2 dalam sebulan); rekap per bulan/semester.

### UI
- Wali (`/absensi`): input saja — tabel segmented, Simpan + Kunci, tanpa panel rekap/log.
- Admin (`/admin/absensi`): monitoring semua rombel per tanggal (terisi, H/S/I/A, status kunci, aksi Lihat/Buka/Tutup) + detail read-only per rombel (rekap, log, kendali kunci).
- Logika bersama di trait `AbsensiDasar`; URL terpisah per peran.

### Matriks peran
- Guru Kelas (`/guru/absensi`): satu-satunya penginput, hanya Rombelnya. Tanpa tombol kunci.
- Guru Mapel (`/guru/absensi`): rekap read-only kelas yang diajar.
- Admin (`/admin/absensi`): monitoring + buka/tutup kunci; tidak bisa menginput (403).
- Orang Tua: 403 (rekap milik anak di portal tiket 11, prefix `orang-tua/`).
