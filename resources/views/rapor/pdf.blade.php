<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rapor Semester</title>
    <style>
        body { font-family: sans-serif; color: #181c22; font-size: 12px; }
        .halaman { page-break-after: always; }
        .halaman:last-child { page-break-after: avoid; }
        .kop { width: 100%; border-collapse: collapse; border-bottom: 3px double #181c22; margin-bottom: 12px; }
        .kop td { vertical-align: middle; padding-bottom: 8px; }
        .kop .logo { width: 70px; text-align: center; }
        .kop .tengah { text-align: center; }
        .kop .nama { font-size: 18px; font-weight: bold; }
        .kop .alamat { font-size: 11px; color: #414753; }
        h2.judul { text-align: center; font-size: 15px; margin: 8px 0 2px; }
        p.subjudul { text-align: center; font-size: 12px; margin: 0 0 10px; }
        h3.seksi { font-size: 13px; margin: 12px 0 4px; }
        table.isi { width: 100%; border-collapse: collapse; }
        table.isi th, table.isi td { border: 1px solid #6b7280; padding: 5px 7px; font-size: 12px; }
        table.isi th { background: #eef0f4; }
        table.biodata td { border: none; padding: 3px 6px; }
        table.biodata td.label { width: 32%; color: #414753; }
        .tengah { text-align: center; }
        .ttd { width: 100%; border-collapse: collapse; margin-top: 18px; }
        .ttd td { width: 33%; text-align: center; vertical-align: top; font-size: 12px; }
        .ttd .ruang { height: 64px; }
    </style>
</head>
<body>
@foreach ($laporans as $laporan)
@php($sekolah = $laporan['pengesahan']['sekolah'])
<div class="halaman">
    <table class="kop">
        <tr>
            <td class="logo">
                @if ($sekolah->logo_path && file_exists(public_path($sekolah->logo_path)))
                    <img src="{{ public_path($sekolah->logo_path) }}" style="max-width: 60px; max-height: 60px;">
                @endif
            </td>
            <td class="tengah">
                <div class="nama">{{ $sekolah->nama_sekolah ?? 'Sekolah Dasar' }}</div>
                <div class="alamat">{{ $sekolah->alamat ?? '' }}{{ $sekolah->npsn ? ' · NPSN '.$sekolah->npsn : '' }}</div>
            </td>
            <td class="logo"></td>
        </tr>
    </table>

    <h2 class="judul">LAPORAN HASIL BELAJAR PESERTA DIDIK</h2>
    <p class="subjudul">Semester {{ ucfirst($laporan['tahun']->semester) }} Tahun Ajaran {{ $laporan['tahun']->nama }}</p>

    <h3 class="seksi">A. Identitas Peserta Didik</h3>
    <table class="isi biodata">
        <tr><td class="label">Nama</td><td><strong>{{ $laporan['siswa']->nama }}</strong></td></tr>
        <tr><td class="label">NIS / NISN</td><td>{{ $laporan['siswa']->nis }} / {{ $laporan['siswa']->nisn ?? '—' }}</td></tr>
        <tr><td class="label">Kelas</td><td>{{ $laporan['rombel']->nama }} (tingkat {{ $laporan['rombel']->tingkat }})</td></tr>
    </table>

    <h3 class="seksi">B. Nilai Hasil Belajar</h3>
    <table class="isi">
        <thead>
            <tr><th style="width: 28px;">No</th><th>Muatan Pelajaran</th><th style="width: 56px;">Nilai</th><th>Deskripsi</th></tr>
        </thead>
        <tbody>
            @forelse ($laporan['mapel'] as $i => $row)
                <tr>
                    <td class="tengah">{{ $i + 1 }}</td>
                    <td>{{ $row['mapel']->nama }}</td>
                    <td class="tengah"><strong>{{ $row['nilai'] ?? '—' }}</strong></td>
                    <td>{{ $row['deskripsi'] ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="tengah">Belum ada nilai.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3 class="seksi">C. Ekstrakurikuler</h3>
    <table class="isi">
        <thead>
            <tr><th style="width: 28px;">No</th><th>Kegiatan</th><th style="width: 90px;">Predikat</th><th>Deskripsi</th></tr>
        </thead>
        <tbody>
            @forelse ($laporan['ekskul'] as $i => $row)
                <tr>
                    <td class="tengah">{{ $i + 1 }}</td>
                    <td>{{ $row['ekskul']->nama }}</td>
                    <td class="tengah">{{ $row['predikat'] ?? '—' }}</td>
                    <td>{{ $row['deskripsi'] ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="tengah">Belum ada kegiatan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3 class="seksi">D. Ketidakhadiran</h3>
    <table class="isi">
        <tr><td>Sakit: <strong>{{ $laporan['presensi']['sakit'] }}</strong> hari</td><td>Izin: <strong>{{ $laporan['presensi']['izin'] }}</strong> hari</td><td>Tanpa keterangan: <strong>{{ $laporan['presensi']['alpa'] }}</strong> hari</td></tr>
    </table>

    @if ($laporan['keputusan'])
        <h3 class="seksi">E. Keputusan</h3>
        <table class="isi">
            <tr><td>{{ $laporan['keputusan'] }}</td></tr>
        </table>
    @endif

    <h3 class="seksi">F. Catatan Wali Kelas</h3>
    <table class="isi">
        <tr><td>{{ $laporan['catatan'] ?? '—' }}</td></tr>
    </table>

    <h3 class="seksi">G. Pengesahan</h3>
    <table class="ttd">
        <tr>
            <td>Orang Tua/Wali<br><br><div class="ruang"></div><br>( {{ $laporan['pengesahan']['ortu']->name ?? '....................' }} )</td>
            <td>{{ $laporan['pengesahan']['tanggal'] }}<br>Wali Kelas<br><br><div class="ruang"></div><br>( {{ $laporan['pengesahan']['wali']->name ?? '....................' }} )<br>{{ $laporan['pengesahan']['wali']->nip ?? '' ? 'NIP '.$laporan['pengesahan']['wali']->nip : '' }}</td>
            <td>Kepala Sekolah<br><br><div class="ruang"></div><br>( {{ $laporan['pengesahan']['kepala'] ?? '....................' }} )</td>
        </tr>
    </table>
</div>
@endforeach
</body>
</html>
