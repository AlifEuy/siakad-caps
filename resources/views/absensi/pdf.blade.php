<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi</title>
    <style>
        @page { margin: 28px; }
        body { font-family: DejaVu Sans, sans-serif; color: #181c22; font-size: 10px; }
        .kop { text-align: center; border-bottom: 3px double #181c22; padding-bottom: 10px; }
        .nama { font-size: 18px; font-weight: bold; }
        h1 { text-align: center; font-size: 15px; margin: 12px 0; }
        .ringkasan { margin: 12px 0; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { border: 1px solid #717785; padding: 5px; vertical-align: top; overflow-wrap: break-word; }
        th { background: #ebedf7; }
        .tengah { text-align: center; }
        .catatan { margin-top: 10px; font-size: 9px; color: #414753; }
    </style>
</head>
<body>
    <div class="kop">
        @if ($sekolah->pemerintah)<div>{{ $sekolah->pemerintah }}</div>@endif
        @if ($sekolah->dinas_pendidikan)<div>{{ $sekolah->dinas_pendidikan }}</div>@endif
        <div class="nama">{{ $sekolah->nama_sekolah ?? 'Sekolah Dasar' }}</div>
        <div>{{ $sekolah->alamat }}{{ $sekolah->npsn ? ' | NPSN '.$sekolah->npsn : '' }}</div>
    </div>
    <h1>LAPORAN ABSENSI SISWA</h1>
    <div>Rombel: {{ $rombel?->nama ?? 'Semua rombel' }}{{ $rombel ? ' | Tahun Ajaran '.$rombel->tahunAjaran->nama : '' }}</div>
    <div>Periode: {{ $mulai->format('d/m/Y') }} sampai {{ $selesai->format('d/m/Y') }}</div>
    <div class="ringkasan">
        Hadir: {{ $hitungan['hadir'] ?? 0 }} &nbsp; | &nbsp;
        Sakit: {{ $hitungan['sakit'] ?? 0 }} &nbsp; | &nbsp;
        Izin: {{ $hitungan['izin'] ?? 0 }} &nbsp; | &nbsp;
        Alpa: {{ $hitungan['alpa'] ?? 0 }} &nbsp; | &nbsp;
        Total: {{ $baris->count() }} catatan
    </div>
    <table>
        <thead>
            <tr>
                <th style="width: 4%">No</th>
                <th style="width: 10%">Tanggal</th>
                <th style="width: 8%">Rombel</th>
                <th style="width: 12%">Tahun Ajaran</th>
                <th style="width: 10%">NIS</th>
                <th style="width: 21%">Nama Siswa</th>
                <th style="width: 9%">Status</th>
                <th style="width: 26%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($baris as $absensi)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $absensi->rombel->nama }}</td>
                    <td>{{ $absensi->rombel->tahunAjaran->nama }}</td>
                    <td>{{ $absensi->siswa->nis }}</td>
                    <td>{{ $absensi->siswa->nama }}</td>
                    <td>{{ ucfirst($absensi->status) }}</td>
                    <td>{{ $absensi->catatan ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="tengah">Belum ada catatan absensi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
    <p class="catatan">Laporan hanya memuat absensi yang sudah disimpan. Jumlah di atas merupakan jumlah catatan kehadiran, bukan jumlah siswa unik.</p>
</body>
</html>
