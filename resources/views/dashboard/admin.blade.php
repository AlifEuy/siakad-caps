<x-app-layout>
    <div class="w-full flex flex-col">
        <p class="text-on-surface-variant text-[13px]">{{ $tahunAktif ? 'T.A. '.$tahunAktif->nama.($semesterAktif ? ' • Semester '.ucfirst($semesterAktif) : '') : 'Belum ada tahun ajaran aktif' }}</p>
        <h1 class="text-headline-lg text-on-surface tracking-tight">Dashboard</h1>
        <p class="mt-1 text-on-surface-variant text-[15px]">Selamat datang, {{ Auth::user()->name }} ({{ \App\Support\Peran::label(Auth::user()->role) }})</p>

        <div class="mt-6 grid grid-cols-2 xl:grid-cols-4 gap-4 order-3 lg:order-none">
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

        <div class="mt-6 grid grid-cols-2 gap-4 order-1 lg:order-none items-stretch">
            <div class="order-1 lg:order-none rounded-xl bg-surface-container-lowest p-4 shadow flex flex-col">
                <div class="flex items-center justify-between">
                    <h2 class="text-[17px] font-bold text-on-surface">MBG Hari Ini</h2>
                    <a href="{{ route('admin.absensi.index') }}" class="text-primary text-sm font-semibold hover:underline">Monitoring ›</a>
                </div>
                <div class="mt-3 flex items-center justify-between rounded-lg bg-surface-container-low px-3 py-2.5">
                    <p class="text-[12px] uppercase tracking-wider text-outline font-semibold">Total Porsi (Hadir)</p>
                    <p class="text-[24px] font-bold text-on-surface">{{ $mbg['total'] }}</p>
                </div>
                <ul class="mt-1 divide-y divide-surface-variant/60">
                    @forelse ($mbg['perRombel'] as $row)
                        <li class="flex items-center justify-between py-2.5 text-[13px]">
                            <span class="font-semibold text-on-surface">Kelas {{ $row['rombel'] }}</span>
                            <span class="font-bold text-on-surface">{{ $row['jumlah'] }} porsi</span>
                        </li>
                    @empty
                        <li class="py-2.5 text-[13px] text-on-surface-variant">Belum ada kehadiran hari ini.</li>
                    @endforelse
                </ul>
            </div>

            @if ($perhatian !== [])
                <div class="order-2 lg:order-none rounded-xl bg-surface-container-lowest p-4 shadow flex flex-col">
                    <h2 class="text-[17px] font-bold text-on-surface">Perlu Perhatian</h2>
                    <ul class="mt-3 space-y-2">
                        @foreach ($perhatian as $item)
                            <li class="flex items-center justify-between gap-2 rounded-lg bg-surface-container-low px-3 py-2.5 text-[13px]">
                                <span class="text-on-surface">{{ $item['teks'] }}</span>
                                <a href="{{ route($item['rute']) }}" class="text-primary text-sm font-semibold hover:underline shrink-0">Lihat ›</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="mt-6 order-4 lg:order-none space-y-4">
            <div class="rounded-xl bg-surface-container-lowest p-4 shadow">
                <h2 class="text-[15px] font-bold text-on-surface">Tren Presensi 30 Hari</h2>
                <div id="grafik-tren" data-label='@json($trenPresensi['label'])' data-seri='@json($trenPresensi['seri'])'></div>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="rounded-xl bg-surface-container-lowest p-4 shadow overflow-hidden">
                    <h2 class="text-[15px] font-bold text-on-surface">Siswa per Tingkat</h2>
                    <div class="w-full min-w-0" id="grafik-tingkat" data-data='@json($komposisiTingkat)'></div>
                </div>
                <div class="rounded-xl bg-surface-container-lowest p-4 shadow overflow-hidden">
                    <h2 class="text-[15px] font-bold text-on-surface">PPDB per Jalur</h2>
                    <div class="w-full min-w-0" id="grafik-ppdb" data-data='@json($ppdbJalur)'></div>
                </div>
            </div>
            <div class="rounded-xl bg-surface-container-lowest p-4 shadow">
                <h2 class="text-[15px] font-bold text-on-surface">Keterisian Nilai per Mapel (%)</h2>
                <div id="grafik-mapl" data-data='@json($keterisianMapel)'></div>
            </div>
            <div class="rounded-xl bg-surface-container-lowest p-4 shadow">
                <h2 class="text-[15px] font-bold text-on-surface">Kesiapan Rapor per Rombel</h2>
                <div id="grafik-rapor" data-data='@json($kesiapanRapor)'></div>
            </div>
        </div>

        <div class="mt-8 order-6 lg:order-none">
            <div class="flex items-center justify-between">
                <h2 class="text-[17px] font-bold text-on-surface">Pengumuman Terbaru</h2>
                <a href="{{ route('admin.pengumuman.index') }}" class="text-primary text-sm font-semibold hover:underline">Kelola ›</a>
            </div>
            <div class="mt-3 grid grid-cols-2 xl:grid-cols-4 gap-3">
                @forelse ($pengumuman as $row)
                    <a href="{{ route('admin.pengumuman.show', $row) }}" class="block rounded-xl bg-surface-container-lowest p-4 shadow hover:bg-surface-container-high transition-colors">
                        <div class="flex items-center gap-2">
                            @if ($row->pin)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-primary-fixed text-on-primary-fixed-variant shrink-0">Pin</span>
                            @endif
                            <p class="font-semibold text-on-surface text-[14px] truncate">{{ $row->judul }}</p>
                        </div>
                        <p class="mt-1 text-[12px] text-on-surface-variant">{{ \App\Models\Pengumuman::labelTarget($row->target) }} &middot; {{ $row->tayang_at ? $row->tayang_at->locale('id')->isoFormat('D MMM YYYY') : 'Langsung' }}</p>
                    </a>
                @empty
                    <p class="text-on-surface-variant text-[14px] col-span-full">Belum ada pengumuman.</p>
                @endforelse
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.ApexCharts === 'undefined') return;

            var ponsel = window.matchMedia('(max-width: 639px)').matches;

            function baca(id) {
                var el = document.getElementById(id);
                if (!el) return null;
                var data = {};
                Array.prototype.forEach.call(el.attributes, function (attr) {
                    if (attr.name.indexOf('data-') === 0) {
                        try {
                            data[attr.name.slice(5)] = JSON.parse(attr.value);
                        } catch (e) {
                            data[attr.name.slice(5)] = attr.value;
                        }
                    }
                });
                return { el: el, data: data };
            }

            var tren = baca('grafik-tren');
            if (tren) {
                new window.ApexCharts(tren.el, {
                    chart: { type: 'area', height: ponsel ? 240 : 300, toolbar: { show: !ponsel }, zoom: { enabled: false } },
                    series: [
                        { name: 'Hadir', data: tren.data.seri.hadir },
                        { name: 'Izin', data: tren.data.seri.izin },
                        { name: 'Sakit', data: tren.data.seri.sakit },
                        { name: 'Alpa', data: tren.data.seri.alpa },
                    ],
                    xaxis: { categories: tren.data.label, tickAmount: ponsel ? 6 : 10, labels: { rotate: ponsel ? -45 : 0 } },
                    legend: { position: 'bottom' },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                }).render();
            }

            function donat(id, judul) {
                var baca_ = baca(id);
                if (!baca_ || baca_.data.data.length === 0) {
                    if (baca_) baca_.el.innerHTML = '<p class="text-on-surface-variant text-[13px] py-6 text-center">Belum ada data.</p>';
                    return;
                }
                new window.ApexCharts(baca_.el, {
                    chart: { type: 'donut', height: ponsel ? 220 : 280 },
                    series: baca_.data.data.map(function (row) { return row.jumlah; }),
                    labels: baca_.data.data.map(function (row) { return row.label; }),
                    legend: { position: 'bottom', fontSize: ponsel ? '12px' : '14px' },
                    dataLabels: { enabled: !ponsel },
                    plotOptions: { pie: { donut: { size: ponsel ? '60%' : '65%' } } },
                }).render();
            }
            donat('grafik-tingkat');
            donat('grafik-ppdb');

            var mapel = baca('grafik-mapl');
            if (mapel && mapel.data.data.length > 0) {
                new window.ApexCharts(mapel.el, {
                    chart: { type: 'bar', height: Math.max(240, mapel.data.data.length * 36), toolbar: { show: false } },
                    series: [{ name: 'Terisi', data: mapel.data.data.map(function (row) { return row.persen; }) }],
                    xaxis: { categories: mapel.data.data.map(function (row) { return row.label; }) },
                    plotOptions: { bar: { horizontal: true, distributed: true } },
                    legend: { show: false },
                    dataLabels: { enabled: false },
                    yaxis: { max: 100 },
                    colors: ['#1275e2'],
                }).render();
            } else if (mapel) {
                mapel.el.innerHTML = '<p class="text-on-surface-variant text-[13px] py-6 text-center">Belum ada data.</p>';
            }

            var rapor = baca('grafik-rapor');
            if (rapor && rapor.data.data.length > 0) {
                new window.ApexCharts(rapor.el, {
                    chart: { type: 'bar', height: Math.max(240, rapor.data.data.length * 44), stacked: true, toolbar: { show: false } },
                    series: [
                        { name: 'Siap', data: rapor.data.data.map(function (row) { return row.siap; }) },
                        { name: 'Kurang', data: rapor.data.data.map(function (row) { return row.total - row.siap; }) },
                    ],
                    xaxis: { categories: rapor.data.data.map(function (row) { return 'Kelas ' + row.rombel; }) },
                    plotOptions: { bar: { horizontal: true } },
                    legend: { position: 'bottom' },
                    dataLabels: { enabled: false },
                    colors: ['#1275e2', '#ffdad6'],
                }).render();
            } else if (rapor) {
                rapor.el.innerHTML = '<p class="text-on-surface-variant text-[13px] py-6 text-center">Belum ada data.</p>';
            }
        });
    </script>
    @endpush
</x-app-layout>
