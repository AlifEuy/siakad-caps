<x-app-layout>
    <div class="w-full">
        <x-page-hero :title="'Halo, '.Auth::user()->name" description="Ruang mengajar yang tertata. Lihat jadwal hari ini dan lanjutkan penilaian siswa Anda." :eyebrow="$tahunAktif ? 'T.A. '.$tahunAktif->nama.' · Ruang Guru' : 'Ruang Guru · SIAKAD SD'" icon="auto_stories">
            <a href="{{ route('guru.jadwal.index') }}" class="ui-hero-action"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>Lihat Jadwal</a>
        </x-page-hero>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card label="Mapel Diampu" ikon="book" :nilai="$mapelCount" :sub="$rombelCount.' rombel'" />
            <x-stat-card label="Rombel Diajar" ikon="meeting_room" :nilai="$rombelCount" :sub="$mapelCount.' mapel'" />
            <x-stat-card label="Projek P5 Dibina" ikon="diversity_3" :nilai="$projekDibina->count()" :sub="$ekskulDibina->count().' ekskul dibina'" />
            <x-stat-card label="Kegiatan Hari Ini" ikon="calendar_month" :nilai="count($mengajarHariIni)" :sub="ucfirst($namaHari)" />
        </div>

        @if ($mengajarHariIni->isNotEmpty())
            <h2 class="mt-8 mb-3 text-[17px] font-bold text-on-surface">Mengajar Hari Ini ({{ ucfirst($namaHari) }})</h2>
            <div class="grid sm:grid-cols-2 gap-3">
                @foreach ($mengajarHariIni as $jadwal)
                    <div class="ui-card flex items-center gap-3 rounded-xl bg-surface-container-lowest p-4 shadow-sm">
                        <span class="text-[12px] font-bold text-primary whitespace-nowrap">{{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}</span>
                        <div class="min-w-0">
                            <p class="font-semibold text-on-surface text-[14px]">{{ $jadwal->mapel->nama }}</p>
                            <p class="text-[12px] text-on-surface-variant">Kelas {{ $jadwal->rombel->nama }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="mt-6 text-on-surface-variant text-[15px]">Tidak ada jadwal mengajar hari ini.</p>
        @endif

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('guru.nilai.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow">Input Nilai</a>
            @if ($projekDibina->isNotEmpty())
                <a href="{{ route('guru.p5.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Nilai P5</a>
            @endif
            @if ($ekskulDibina->isNotEmpty())
                <a href="{{ route('guru.ekskul.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Ekskul</a>
            @endif
            <a href="{{ route('guru.jadwal.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Lihat Jadwal</a>
        </div>

        @if ($tugasTertunda !== [])
            <h2 class="mt-8 mb-3 text-[17px] font-bold text-on-surface">Tugas Tertunda</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach ($tugasTertunda as $tugas)
                    <a href="{{ route($tugas['rute'], $tugas['param']) }}" class="ui-card flex items-center justify-between gap-2 rounded-xl bg-surface-container-lowest p-4 shadow-sm hover:bg-surface-container transition-colors">
                        <span class="text-[13px] text-on-surface">{{ $tugas['pesan'] }}</span>
                        <span class="material-symbols-outlined text-primary text-[18px] shrink-0">arrow_forward</span>
                    </a>
                @endforeach
            </div>
        @else
            <p class="mt-6 text-on-surface-variant text-[15px]">Tidak ada tugas tertunda.</p>
        @endif

        @if ($keterisianMapel !== [])
            <div class="ui-card mt-8 rounded-xl bg-surface-container-lowest p-4 shadow">
                <h2 class="text-[15px] font-bold text-on-surface">Keterisian Nilai per Mapel (%)</h2>
                <div class="w-full min-w-0" id="grafik-mapel" data-data='@json($keterisianMapel)'></div>
            </div>
        @endif

        <div class="mt-6 flex items-center justify-between">
            <h2 class="text-[17px] font-bold text-on-surface">Pengumuman</h2>
            <a href="{{ route('guru.pengumuman.index') }}" class="text-primary text-sm font-semibold hover:underline">Semua ›</a>
        </div>
        <div class="mt-3 space-y-2">
            @forelse ($pengumuman as $row)
                <a href="{{ route('guru.pengumuman.show', $row) }}" class="ui-card flex items-center gap-2 rounded-xl bg-surface-container-lowest p-4 shadow-sm hover:bg-surface-container transition-colors">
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

    @if ($keterisianMapel !== [])
        @push('scripts')
        <script>
            window.siakadPage(function () {
                if (typeof window.ApexCharts === 'undefined') return;
                var ponsel = window.matchMedia('(max-width: 639px)').matches;
                var el = document.getElementById('grafik-mapel');
                if (!el) return;
                var data = JSON.parse(el.dataset.data);
                if (!data || data.length === 0) { el.innerHTML = '<p class="text-on-surface-variant text-[13px] py-6 text-center">Belum ada data.</p>'; return; }
                new window.ApexCharts(el, {
                    chart: { type: 'bar', height: Math.max(200, data.length * 32), toolbar: { show: false } },
                    series: [{ name: 'Terisi', data: data.map(function (row) { return row.persen; }) }],
                    xaxis: { categories: data.map(function (row) { return row.label; }) },
                    plotOptions: { bar: { horizontal: true, distributed: true } },
                    legend: { show: false },
                    dataLabels: { enabled: false },
                    yaxis: { max: 100 },
                    colors: ['#1275e2'],
                }).render();
            });
        </script>
        @endpush
    @endif
</x-app-layout>