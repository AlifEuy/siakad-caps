<x-app-layout>
    <div class="w-full">
        <p class="text-on-surface-variant text-[13px]">{{ $tahunAktif ? 'T.A. '.$tahunAktif->nama.($semesterAktif ? ' • Semester '.ucfirst($semesterAktif) : '') : 'Belum ada tahun ajaran aktif' }}</p>
        <h1 class="text-headline-lg text-on-surface tracking-tight">Dashboard</h1>
        <p class="mt-1 text-on-surface-variant text-[15px]">Selamat datang, {{ Auth::user()->name }} ({{ \App\Support\Peran::label(Auth::user()->role) }})</p>

        <div class="mt-6 grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <x-stat-card label="Siswa Aktif" ikon="school" :nilai="$totalSiswa" :sub="$siswaL.' Laki-laki · '.$siswaP.' Perempuan'" />
            <x-stat-card label="Guru Aktif" ikon="person" :nilai="$guruKelas + $guruMapel" :sub="$guruKelas.' Guru Kelas · '.$guruMapel.' Guru Mapel'" />
            <x-stat-card label="Rombel" ikon="meeting_room" :nilai="$totalRombel" :sub="$totalMapel.' Mata Pelajaran'" />
            <div class="bg-surface-container-lowest rounded-xl p-5 shadow">
                <div class="flex items-center justify-between">
                    <span class="text-[12px] uppercase tracking-wider text-outline font-semibold">Periode Aktif</span>
                    <span class="material-symbols-outlined text-primary text-[22px]">date_range</span>
                </div>
                <p class="mt-2 text-[20px] font-semibold text-on-surface">{{ $tahunAktif?->nama ?? '—' }}</p>
                <p class="mt-1 text-[12px] text-on-surface-variant">Semester {{ $semesterAktif ? ucfirst($semesterAktif) : '—' }}</p>
            </div>
        </div>

        <h2 class="mt-8 mb-3 text-[17px] font-bold text-on-surface">Kelola Data</h2>        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([['Pengguna', 'group', 'admin.pengguna.index'], ['Tahun Ajaran', 'date_range', 'admin.tahun-ajaran.index'], ['Mapel', 'book', 'admin.mapel.index'], ['Rombel', 'meeting_room', 'admin.rombel.index'], ['Guru', 'person', 'admin.guru.index'], ['Siswa', 'school', 'admin.siswa.index'], ['PPDB', 'how_to_reg', 'admin.ppdb-periode.index'], ['Jadwal', 'calendar_month', 'admin.jadwal.index'], ['Monitoring Absensi', 'fact_check', 'admin.absensi.index'], ['TP & KKTP', 'target', 'admin.tp.index'], ['Nilai', 'grade', 'admin.nilai.index'], ['Projek P5', 'diversity_3', 'admin.p5.index'], ['Nilai P5', 'stars', 'admin.p5-nilai.index'], ['Ekstrakurikuler', 'hiking', 'admin.ekskul.index'], ['Catatan Wali', 'edit_note', 'admin.catatan.index'], ['Rapor', 'workspace_premium', 'admin.rapor.index'], ['Kenaikan Kelas', 'trending_up', 'admin.kenaikan.index'], ['Pengumuman', 'campaign', 'admin.pengumuman.index'], ['Pengaturan', 'settings', 'admin.pengaturan.show']] as [$label, $ikon, $rute])
                <a href="{{ route($rute) }}" class="flex items-center gap-3 rounded-xl bg-surface-container-lowest p-4 shadow hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined text-primary text-[24px]">{{ $ikon }}</span>
                    <span class="font-semibold text-on-surface text-[15px]">{{ $label }}</span>
                </a>
            @endforeach
        </div>

        <div class="mt-8 flex items-center justify-between">
            <h2 class="text-[17px] font-bold text-on-surface">Pengumuman Terbaru</h2>
            <a href="{{ route('admin.pengumuman.index') }}" class="text-primary text-sm font-semibold hover:underline">Kelola ›</a>
        </div>
        <div class="mt-3 grid sm:grid-cols-2 gap-3">
            @forelse ($pengumuman as $row)
                <div class="rounded-xl bg-surface-container-lowest p-4 shadow">
                    <div class="flex items-center gap-2">
                        @if ($row->pin)
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-primary-fixed text-on-primary-fixed-variant">Pin</span>
                        @endif
                        <p class="font-semibold text-on-surface text-[14px] truncate">{{ $row->judul }}</p>
                    </div>
                    <p class="mt-1 text-[12px] text-on-surface-variant">{{ \App\Models\Pengumuman::labelTarget($row->target) }}</p>
                </div>
            @empty
                <p class="text-on-surface-variant text-[14px]">Belum ada pengumuman.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
