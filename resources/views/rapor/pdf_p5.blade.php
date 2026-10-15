<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rapor P5</title>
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
        .ttd td { width: 50%; text-align: center; vertical-align: top; font-size: 12px; }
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

    <h2 class="judul">RAPOR PROJEK PENGUATAN PROFIL PELAJAR PANCASILA</h2>
    <p class="subjudul">Semester {{ ucfirst($laporan['tahun']->semester) }} Tahun Ajaran {{ $laporan['tahun']->nama }}</p>

    <table class="isi biodata">
        <tr><td class="label">Nama</td><td><strong>{{ $laporan['siswa']->nama }}</strong></td></tr>
        <tr><td class="label">NIS / NISN</td><td>{{ $laporan['siswa']->nis }} / {{ $laporan['siswa']->nisn ?? '—' }}</td></tr>
        <tr><td class="label">Kelas</td><td>{{ $laporan['rombel']->nama }} (tingkat {{ $laporan['rombel']->tingkat }})</td></tr>
    </table>

    @forelse ($laporan['p5'] as $row)
        <h3 class="seksi">{{ \App\Models\ProjekP5::labelTema($row['projek']->tema) }} — {{ $row['projek']->judul }}</h3>
        @if ($row['projek']->deskripsi)
            <p>{{ $row['projek']->deskripsi }}</p>
        @endif
        <table class="isi">
            <tr><th style="width: 32%;">Capaian</th><td><strong>{{ $row['predikat'] ? $row['predikat'].' — '.\App\Models\NilaiP5::labelPredikat($row['predikat']) : '—' }}</strong></td></tr>
            <tr><th>Narasi</th><td>{{ $row['deskripsi'] ?? '—' }}</td></tr>
        </table>
    @empty
        <p>Belum ada projek P5 semester ini.</p>
    @endforelse

    <table class="ttd">
        <tr>
            <td>{{ $laporan['pengesahan']['tanggal'] }}<br>Wali Kelas<br><br><div class="ruang"></div><br>( {{ $laporan['pengesahan']['wali']->name ?? '....................' }} )<br>{{ $laporan['pengesahan']['wali']->nip ?? '' ? 'NIP '.$laporan['pengesahan']['wali']->nip : '' }}</td>
            <td>Kepala Sekolah<br><br><div class="ruang"></div><br>( {{ $laporan['pengesahan']['kepala'] ?? '....................' }} )</td>
        </tr>
    </table>
</div>
@endforeach
</body>
</html>
