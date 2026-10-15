<x-app-layout>
    <div class="w-full">
        <p class="text-on-surface-variant text-[13px]">{{ $tahunAktif ? 'T.A. '.$tahunAktif->nama : 'Belum ada tahun ajaran aktif' }}</p>
        <h1 class="text-headline-lg text-on-surface tracking-tight">Halo, {{ Auth::user()->name }}</h1>

        <h2 class="mt-6 mb-3 text-[17px] font-bold text-on-surface">Mengajar Hari Ini ({{ ucfirst($namaHari) }})</h2>

        @if ($mengajarHariIni->isNotEmpty())
            <div class="grid sm:grid-cols-2 gap-3">
                @foreach ($mengajarHariIni as $jadwal)
                    <div class="flex items-center gap-3 rounded-xl bg-surface-container-lowest p-4 shadow-sm">
                        <span class="text-[12px] font-bold text-primary whitespace-nowrap">{{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}</span>
                        <div class="min-w-0">
                            <p class="font-semibold text-on-surface text-[14px]">{{ $jadwal->mapel->nama }}</p>
                            <p class="text-[12px] text-on-surface-variant">Kelas {{ $jadwal->rombel->tingkat }}{{ $jadwal->rombel->nama }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-on-surface-variant text-[15px]">Tidak ada jadwal mengajar hari ini.</p>
        @endif

        <div class="mt-6">
            <a href="{{ route('guru.absensi.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Rekap Absensi</a>
        </div>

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
