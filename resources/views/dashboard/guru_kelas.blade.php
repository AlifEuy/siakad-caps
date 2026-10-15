<x-app-layout>
    <div class="w-full">
        <p class="text-on-surface-variant text-[13px]">{{ $tahunAktif ? 'T.A. '.$tahunAktif->nama : 'Belum ada tahun ajaran aktif' }}</p>
        <h1 class="text-headline-lg text-on-surface tracking-tight">Halo, {{ Auth::user()->name }}</h1>

        @if ($rombel)
            <div class="mt-6 grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
                <x-stat-card label="Rombel Saya" ikon="meeting_room" :nilai="'Kelas '.$rombel->tingkat.$rombel->nama" :sub="$jumlahSiswa.' siswa'" />
                <x-stat-card label="Absensi Hari Ini" ikon="fact_check" :nilai="$absensiTerisi > 0 ? 'Sudah diisi' : 'Belum diisi'" :sub="ucfirst($namaHari).' • '.$absensiTerisi.' catatan'" />
                <x-stat-card label="Kegiatan Hari Ini" ikon="calendar_month" :nilai="count($jadwalHariIni)" :sub="ucfirst($namaHari)" />
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('guru.absensi.index', ['rombel_id' => $rombel->id]) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow">Input Absensi</a>
                <a href="{{ route('guru.jadwal.index', ['rombel_id' => $rombel->id]) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Lihat Jadwal</a>
            </div>

            @if ($jadwalHariIni->isNotEmpty())
                <h2 class="mt-8 mb-3 text-[17px] font-bold text-on-surface">Jadwal Hari Ini ({{ ucfirst($namaHari) }})</h2>
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach ($jadwalHariIni as $jadwal)
                        <div class="flex items-center gap-3 rounded-xl bg-surface-container-lowest p-4 shadow-sm">
                            <span class="text-[12px] font-bold text-primary whitespace-nowrap">{{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}</span>
                            <div class="min-w-0">
                                <p class="font-semibold text-on-surface text-[14px]">{{ $jadwal->label() }}{{ $jadwal->jenis === 'mapel' ? ' — '.$jadwal->mapel->nama : '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @else
            <p class="mt-6 text-on-surface-variant text-[15px]">Anda belum menjadi wali rombel mana pun.</p>
        @endif

        <div class="mt-6 flex items-center justify-between">
            <h2 class="text-[17px] font-bold text-on-surface">Pengumuman</h2>
            <a href="{{ route('guru.pengumuman.index') }}" class="text-primary text-sm font-semibold hover:underline">Semua ›</a>
        </div>
        <div class="mt-3 space-y-2">
            @forelse ($pengumuman as $row)
                <a href="{{ route('guru.pengumuman.show', $row) }}" class="flex items-center gap-2 rounded-xl bg-surface-container-lowest p-4 shadow-sm hover:bg-surface-container transition-colors">
                    @if ($row->pin)
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-primary-fixed text-on-primary-fixed-variant shrink-0">Pin</span>
                    @endif
                    <p class="font-semibold text-on-surface text-[14px] truncate">{{ $row->judul }}</p>
                </a>
            @empty
                <p class="text-on-surface-variant text-[14px]">Belum ada pengumuman.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
