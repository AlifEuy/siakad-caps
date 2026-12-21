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
        .kop-atas { font-size: 12px; font-weight: 600; text-transform: uppercase; }
        .kop-atas-dinas { font-size: 14px; font-weight: bold; }
        h2.judul { text-align: center; font-size: 15px; margin: 8px 0 2px; }
        p.subjudul { text-align: center; font-size: 12px; margin: 0 0 10px; }
        h3.seksi { font-size: 13px; margin: 12px 0 4px; }
        table.isi { width: 100%; border-collapse: collapse; }
        table.isi th, table.isi td { border: 1px solid #6b7280; padding: 5px 7px; font-size: 12px; }
        table.isi th { background: #eef0f4; }
        .biodata { margin: 2px 0 4px 6px; }
        .biodata .baris { margin-bottom: 2px; }
        .biodata .label { display: inline-block; width: 76px; }
        .biodata .titik { display: inline-block; width: 10px; }
        .tengah { text-align: center; }
        .ttd { width: 100%; border-collapse: collapse; margin-top: 18px; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; font-size: 12px; }
        .ttd .ruang { height: 64px; }
        .ttd-tanggal, .ttd-mengetahui { text-align: right; margin: 0 0 4px; }
    </style>
</head>
<body>
@foreach ($laporans as $laporan)
@php($sekolah = $laporan['pengesahan']['sekolah'])
<div class="halaman">
    <table class="kop">
        <tr>
            <td class="logo">
                @php($logoPdf = $sekolah->logo_path ? Storage::disk('public')->path($sekolah->logo_path) : null)
                @if ($logoPdf && file_exists($logoPdf))
                    <img src="{{ $logoPdf }}" style="max-width: 60px; max-height: 60px;">
                @endif
            </td>
            <td class="tengah">
                @if ($sekolah->pemerintah)
                    <div class="kop-atas">{{ $sekolah->pemerintah }}</div>
                @endif
                @if ($sekolah->dinas_pendidikan)
                    <div class="kop-atas kop-atas-dinas">{{ $sekolah->dinas_pendidikan }}</div>
                @endif
                <div class="nama">{{ $sekolah->nama_sekolah ?? 'Sekolah Dasar' }}</div>
                <div class="alamat">{{ $sekolah->alamat ?? '' }}{{ $sekolah->npsn ? ' · NPSN '.$sekolah->npsn : '' }}</div>
            </td>
            <td class="logo"></td>
        </tr>
    </table>

    <h2 class="judul">RAPOR PROJEK PENGUATAN PROFIL PELAJAR PANCASILA</h2>
    <p class="subjudul">Semester {{ ucfirst($laporan['tahun']->semester) }} Tahun Ajaran {{ $laporan['tahun']->nama }}</p>

    <div class="biodata">
        <div class="baris"><span class="label">Nama</span><span class="titik">:</span><span class="nilai"><strong>{{ $laporan['siswa']->nama }}</strong></span></div>
        <div class="baris"><span class="label">NIS / NISN</span><span class="titik">:</span><span class="nilai">{{ $laporan['siswa']->nis }} / {{ $laporan['siswa']->nisn ?? '—' }}</span></div>
        <div class="baris"><span class="label">Kelas</span><span class="titik">:</span><span class="nilai">{{ $laporan['rombel']->nama }} (tingkat {{ $laporan['rombel']->tingkat }})</span></div>
    </div>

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

    <p class="ttd-tanggal">{{ $laporan['pengesahan']['kota'] ?: '....................' }}, {{ $laporan['pengesahan']['tanggal'] }}</p>
    <p class="ttd-mengetahui">Mengetahui,</p>
    <table class="ttd">
        <tr>
            <td>Wali Kelas<br><br><div class="ruang"></div><br><strong>{{ $laporan['pengesahan']['wali']->name ?? '....................' }}</strong><br>{{ $laporan['pengesahan']['nip_wali'] ? 'NIP '.$laporan['pengesahan']['nip_wali'] : 'NIP ....................' }}</td>
            <td>Kepala Sekolah<br><br><div class="ruang"></div><br><strong>{{ $laporan['pengesahan']['kepala'] ?? '....................' }}</strong><br>{{ $laporan['pengesahan']['nip_kepala'] ? 'NIP '.$laporan['pengesahan']['nip_kepala'] : 'NIP ....................' }}</td>
        </tr>
    </table>
</div>
@endforeach
</body>
</html>
