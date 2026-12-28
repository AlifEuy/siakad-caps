<x-app-layout>
    <div class="w-full">
        <x-page-hero :title="'Halo, '.Auth::user()->name" description="Dampingi proses belajar hari ini. Kelola kehadiran, nilai, dan perkembangan kelas dengan lebih mudah." :eyebrow="$tahunAktif ? 'T.A. '.$tahunAktif->nama.' · Ruang Guru' : 'Ruang Guru · SIAKAD SD'" icon="school">
            <a href="{{ route('guru.jadwal.index') }}" class="ui-hero-action"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>Lihat Jadwal</a>
        </x-page-hero>

        @if ($rombel)
            <div class="mt-6 grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
                <x-stat-card label="Rombel Saya" ikon="meeting_room" :nilai="'Kelas '.$rombel->nama" :sub="$jumlahSiswa.' siswa'" />
                <x-stat-card label="Absensi Hari Ini" ikon="fact_check" :nilai="$absensiTerisi > 0 ? 'Sudah diisi' : 'Belum diisi'" :sub="ucfirst($namaHari).' • '.$absensiTerisi.' catatan'" />
                <x-stat-card label="Kegiatan Hari Ini" ikon="calendar_month" :nilai="count($jadwalHariIni)" :sub="ucfirst($namaHari)" />
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('guru.absensi.index', ['rombel_id' => $rombel->id]) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow">Input Absensi</a>
                <a href="{{ route('guru.nilai.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Input Nilai</a>
                <a href="{{ route('guru.rapor.rombel', $rombel) }}#catatan" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Catatan Wali</a>
                <a href="{{ route('guru.rapor.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Rapor</a>
                <a href="{{ route('guru.jadwal.index', ['rombel_id' => $rombel->id]) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Lihat Jadwal</a>
            </div>

            @if ($jadwalHariIni->isNotEmpty())
                <h2 class="mt-8 mb-3 text-[17px] font-bold text-on-surface">Jadwal Hari Ini ({{ ucfirst($namaHari) }})</h2>
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach ($jadwalHariIni as $jadwal)
                        <div class="ui-card flex items-center gap-3 rounded-xl bg-surface-container-lowest p-4 shadow-sm">
                            <span class="text-[12px] font-bold text-primary whitespace-nowrap">{{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}</span>
                            <div class="min-w-0">
                                <p class="font-semibold text-on-surface text-[14px]">{{ $jadwal->label() }}{{ $jadwal->jenis === 'mapel' ? ' — '.$jadwal->mapel->nama : '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="mt-8 grid xl:grid-cols-2 gap-4">
                <div class="ui-card rounded-xl bg-surface-container-lowest p-4 shadow">
                    <h2 class="text-[15px] font-bold text-on-surface">Tren Presensi 30 Hari</h2>
                    <div id="grafik-tren" data-label='@json($trenPresensi['label'])' data-seri='@json($trenPresensi['seri'])'></div>
                </div>
                <div class="ui-card rounded-xl bg-surface-container-lowest p-4 shadow">
                    <h2 class="text-[15px] font-bold text-on-surface">Kesiapan Rapor</h2>
                    <div class="w-full min-w-0" id="grafik-rapor" data-data='@json($kesiapanRapor)'></div>
                </div>
            </div>

            <div class="mt-4 grid xl:grid-cols-2 gap-4">
                <div class="ui-card rounded-xl bg-surface-container-lowest p-4 shadow overflow-hidden">
                    <h2 class="text-[15px] font-bold text-on-surface">Keterisian Nilai per Mapel (%)</h2>
                    <div class="w-full min-w-0" id="grafik-mapel" data-data='@json($keterisianMapel)'></div>
                </div>
                <div class="ui-card rounded-xl bg-surface-container-lowest p-4 shadow overflow-hidden">
                    <h2 class="text-[15px] font-bold text-on-surface">Distribusi Level Nilai</h2>
                    <div class="w-full min-w-0" id="grafik-level" data-data='@json($distribusiLevel)'></div>
                </div>
            </div>
        @else
            <p class="mt-6 text-on-surface-variant text-[15px]">Anda belum menjadi wali rombel mana pun.</p>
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

    @push('scripts')
    <script>
        window.siakadPage(function () {
            if (typeof window.ApexCharts === 'undefined') return;

            var ponsel = window.matchMedia('(max-width: 639px)').matches;

            function baca(id) {
                var el = document.getElementById(id);
                if (!el) return null;
                var data = {};
                Array.prototype.forEach.call(el.attributes, function (attr) {
                    if (attr.name.indexOf('data-') === 0) {
                        try { data[attr.name.slice(5)] = JSON.parse(attr.value); }
                        catch (e) { data[attr.name.slice(5)] = attr.value; }
                    }
                });
                return { el: el, data: data };
            }

            var tren = baca('grafik-tren');
            if (tren) {
                new window.ApexCharts(tren.el, {
                    chart: { type: 'area', height: ponsel ? 240 : 280, toolbar: { show: !ponsel }, zoom: { enabled: false } },
                    series: [
                        { name: 'Hadir', data: tren.data.seri.hadir },
                        { name: 'Izin', data: tren.data.seri.izin },
                        { name: 'Sakit', data: tren.data.seri.sakit },
                        { name: 'Alpa', data: tren.data.seri.alpa },
                    ],
                    xaxis: { categories: tren.data.label, tickAmount: tren.el.clientWidth < 480 ? 4 : 8, labels: { rotate: -45 } },
                    legend: { position: 'bottom' },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                }).render();
            }

            function donat(id) {
                var b = baca(id);
                if (!b || !b.data.data || b.data.data.length === 0) {
                    if (b) b.el.innerHTML = '<p class="text-on-surface-variant text-[13px] py-6 text-center">Belum ada data.</p>';
                    return;
                }
                new window.ApexCharts(b.el, {
                    chart: { type: 'donut', height: ponsel ? 220 : 260 },
                    series: b.data.data.map(function (row) { return row.jumlah; }),
                    labels: b.data.data.map(function (row) { return row.label; }),
                    legend: { position: 'bottom', fontSize: ponsel ? '12px' : '14px' },
                    dataLabels: { enabled: !ponsel },
                    plotOptions: { pie: { donut: { size: ponsel ? '60%' : '65%' } } },
                }).render();
            }
            donat('grafik-rapor');
            donat('grafik-level');

            var mapel = baca('grafik-mapel');
            if (mapel && mapel.data.data && mapel.data.data.length > 0) {
                new window.ApexCharts(mapel.el, {
                    chart: { type: 'bar', height: Math.max(200, mapel.data.data.length * 32), toolbar: { show: false } },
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
        });
    </script>
    @endpush
</x-app-layout>
