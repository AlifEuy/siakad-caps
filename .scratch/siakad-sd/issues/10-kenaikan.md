# 10: Kenaikan Kelas dan Kelulusan

**What to build:** Rekomendasi Kenaikan Kelas berkode warna per Siswa (hijau/kuning/merah, ambang 0 / 1–3 / >3 TP tak tuntas, P5 MB memicu merah), keputusan akhir oleh Admin termasuk musyawarah untuk kasus merah, TP tak tuntas yang terbawa ke kelas berikut, Kelulusan kelas 6, dan status pindah/keluar.

**Blocked by:** 07 (Nilai Formatif-Sumatif), 09 (Rapor Merdeka dan PDF).

**Status:** ready-for-agent

- [ ] Daftar kenaikan menampilkan rekomendasi berwarna yang sesuai ketuntasan TP
- [ ] Admin bisa memfinalkan naik/tidak naik (kasus merah lewat musyawarah), TP tak tuntas terbawa, serta lulus dan status pindah/keluar

## Detail perilaku & UI

Referensi UI: `docs/templates/.../kenaikan_kelas_kolektif_admin_siakad_sd*` (diputus ronde ini: kriteria Q20/spec menang — rata-rata + alpa hanya kolom info, bukan penentu) + token `my_design_system/DESIGN.md`.

### Perilaku
- Layar sidang per Rombel: periode asal → target (kelas + T.A. baru); banner kriteria (ambang 0 / 1–3 / >3 TP tak tuntas, P5 MB memicu merah); ringkasan hitung Naik/Pertimbangan/Tinggal.
- Per siswa: badge Rekomendasi hijau/kuning/merah dari ketuntasan TP + P5; rata-rata dan alpa tampil sebagai info; Keputusan Final dropdown default = rekomendasi; kasus merah wajib catatan musyawarah (wali + ortu) — tanpa itu tidak bisa difinalkan.
- Terapkan Rekomendasi ke Seluruh Siswa + Eksekusi kolektif via modal konfirmasi (irreversible: pindahkan yang naik, TP tak tuntas carry-over, bekukan rapor, arsipkan tahun berjalan).
- Kelulusan khusus kelas 6 + status pindah/keluar yang menghentikan data akademik Siswa.

### UI
- Desktop: tabel (checkbox, Siswa + NIS, Nilai, Ketuntasan TP, Alpa info, Rekomendasi badge, Catatan) + bar Eksekusi; modal konfirmasi berisi checklist ringkasan eksekusi.
- Mobile: kartu per siswa (badge Rekom, rata-rata, alpa, dropdown Keputusan) + bar Eksekusi bawah + bottom-nav.

### Matriks peran
- Admin: sidang + keputusan + eksekusi (sesuai spec: keputusan di tangan Admin).
- Guru Kelas: read-only Rombelnya. Guru Mapel dan Orang Tua: 403.
