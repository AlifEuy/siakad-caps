<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Pendaftaran {{ $pendaftar->no_registrasi }}</title>
    <style>
        body { font-family: sans-serif; color: #181c22; }
        h1 { font-size: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        td { border: 1px solid #c1c6d5; padding: 8px; font-size: 13px; }
        .label { width: 40%; color: #414753; }
    </style>
</head>
<body>
    <h1>Bukti Pendaftaran PPDB</h1>
    <p>No. Registrasi: <strong>{{ $pendaftar->no_registrasi }}</strong></p>
    <table>
        <tr><td class="label">Nama Calon Siswa</td><td>{{ $pendaftar->nama }}</td></tr>
        <tr><td class="label">NIK</td><td>{{ $pendaftar->nik }}</td></tr>
        <tr><td class="label">Tempat, Tanggal Lahir</td><td>{{ $pendaftar->tempat_lahir }}, {{ $pendaftar->tanggal_lahir->locale('id')->isoFormat('D MMMM YYYY') }}</td></tr>
        <tr><td class="label">Jalur</td><td>{{ ucfirst($pendaftar->jalur) }}</td></tr>
        <tr><td class="label">Orang Tua / Wali</td><td>{{ $pendaftar->ortu_nama }} ({{ $pendaftar->ortu_kontak }})</td></tr>
        <tr><td class="label">Periode</td><td>{{ $pendaftar->periode->nama }} &middot; T.A. {{ $pendaftar->periode->tahunAjaran->nama }}</td></tr>
    </table>
</body>
</html>
