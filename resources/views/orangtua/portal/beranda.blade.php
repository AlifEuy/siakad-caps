<x-app-layout>
    <div class="w-full space-y-6">
        <x-page-hero :title="'Halo, '.Auth::user()->name" description="Setiap langkah belajar berarti. Ikuti kehadiran, capaian, dan kabar terbaru anak Anda." eyebrow="Ruang Orang Tua" icon="family_restroom">
            <a href="{{ route('orang-tua.buku-rapor.index', ['anak_id' => $anak?->id]) }}" class="ui-hero-action"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">menu_book</span>Buku Rapor</a>
        </x-page-hero>
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Perkembangan Anak</h2>
                <div class="mt-3">
                    @include('orangtua.portal._nav')
                </div>
            </div>

            <div class="px-6 pb-6 space-y-4">
                @if (! $anak || ! $anak->rombel)
                    @include('orangtua.portal.kosong', ['semua' => $semua, 'anak' => null, 'pesan' => 'Anak ini tidak bersekolah aktif. Lihat arsip di Buku Rapor.'])
                @else
                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                        <p class="font-bold text-on-surface text-[15px]">{{ $anak->nama }}</p>
                        <p class="mt-1 text-[13px] text-on-surface-variant">NIS {{ $anak->nis }} &middot; Kelas {{ $anak->rombel->nama }} &middot; Wali: {{ $anak->rombel->wali->name ?? '—' }}@if ($anak->rombel->wali && ! $anak->rombel->wali->is_active) (Nonaktif)@endif</p>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                            <p class="text-[11px] uppercase tracking-wider text-outline font-semibold">Presensi Hari Ini</p>
                            <p class="mt-2 text-[15px] font-semibold text-on-surface">{{ $hadirHariIni ? ucfirst($hadirHariIni) : 'Belum ada catatan' }}</p>
                        </div>
                        <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                            <p class="text-[11px] uppercase tracking-wider text-outline font-semibold">Sakit</p>
                            <p data-ui-number class="mt-2 text-[20px] font-bold text-on-surface">{{ $laporan['presensi']['sakit'] }}</p>
                        </div>
                        <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                            <p class="text-[11px] uppercase tracking-wider text-outline font-semibold">Izin</p>
                            <p data-ui-number class="mt-2 text-[20px] font-bold text-on-surface">{{ $laporan['presensi']['izin'] }}</p>
                        </div>
                        <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                            <p class="text-[11px] uppercase tracking-wider text-outline font-semibold">Alpa</p>
                            <p data-ui-number class="mt-2 text-[20px] font-bold text-error">{{ $laporan['presensi']['alpa'] }}</p>
                        </div>
                    </div>

                    <div class="grid xl:grid-cols-2 gap-4">
                        <div class="ui-card rounded-xl bg-surface-container-lowest p-4 shadow">
                            <h2 class="text-[15px] font-bold text-on-surface">Tren Kehadiran 30 Hari</h2>
                            <div id="grafik-tren" data-label='@json($trenPresensi['label'])' data-seri='@json($trenPresensi['seri'])'></div>
                        </div>
                        <div class="ui-card rounded-xl bg-surface-container-lowest p-4 shadow">
                            <h2 class="text-[15px] font-bold text-on-surface">Rekap Semester</h2>
                            <div class="w-full min-w-0" id="grafik-rekap" data-data='@json($rekapSemester)'></div>
                        </div>
                    </div>

                    <div class="ui-card rounded-xl bg-surface-container-lowest p-4 shadow">
                        <div class="flex items-center justify-between">
                            <h2 class="text-[15px] font-bold text-on-surface">Nilai Terbaru per Mapel</h2>
                            <a href="{{ route('orang-tua.nilai.index', ['anak_id' => $anak->id]) }}" class="text-primary text-[13px] font-semibold hover:underline">Semua ›</a>
                        </div>
                        <div class="mt-3 space-y-2">
                            @forelse ($laporan['mapel'] as $row)
                                <div class="flex items-center gap-3">
                                    <p class="w-32 shrink-0 font-semibold text-on-surface text-[13px] truncate">{{ $row['mapel']->nama }}</p>
                                    <div class="h-2 flex-1 rounded-full bg-surface-container overflow-hidden">
                                        <div class="h-full bg-primary-container rounded-full" style="width: {{ $row['nilai'] ?? 0 }}%;"></div>
                                    </div>
                                    <span class="w-10 text-right font-bold text-on-surface text-[13px]">{{ $row['nilai'] ?? '—' }}</span>
                                </div>
                            @empty
                                <p class="text-[13px] text-on-surface-variant">Belum ada nilai.</p>
                            @endforelse
                        </div>
                    </div>

                    @if (! empty($laporan['catatan']))
                        <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                            <p class="font-bold text-on-surface text-[14px]">Catatan Wali Kelas</p>
                            <p class="mt-2 text-[13px] text-on-surface">{{ $laporan['catatan'] }}</p>
                        </div>
                    @endif

                    @if ($ppdb->isNotEmpty())
                        <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                            <p class="font-bold text-on-surface text-[14px]">Status PPDB</p>
                            <div class="mt-2 space-y-1.5 text-[13px]">
                                @foreach ($ppdb as $daftar)
                                    <p class="text-on-surface">{{ $daftar->nama }} — <strong>{{ ucfirst(str_replace('_', ' ', $daftar->status)) }}</strong> <span class="text-on-surface-variant">({{ $daftar->periode->nama }})</span></p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                        <div class="flex items-center justify-between">
                            <p class="font-bold text-on-surface text-[14px]">Pengumuman</p>
                            <a href="{{ route('orang-tua.pengumuman.index') }}" class="text-primary text-[13px] font-semibold hover:underline">Semua ›</a>
                        </div>
                        <div class="mt-2 space-y-2">
                            @forelse ($pengumuman as $row)
                                <a href="{{ route('orang-tua.pengumuman.show', $row) }}" class="block text-[13px] font-semibold text-on-surface hover:underline">{{ $row->judul }}</a>
                            @empty
                                <p class="text-[13px] text-on-surface-variant">Belum ada pengumuman.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                        <div class="flex items-center justify-between">
                            <p class="font-bold text-on-surface text-[14px]">Buku Rapor</p>
                            <a href="{{ route('orang-tua.buku-rapor.index', ['anak_id' => $anak->id]) }}" class="text-primary text-[13px] font-semibold hover:underline">Semua ›</a>
                        </div>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @if ($raporTerkunci)
                                <a href="{{ route('orang-tua.rapor.show', $anak) }}" class="px-4 py-2 rounded-full bg-primary text-on-primary text-[13px] font-semibold">Lihat Online</a>
                                <a href="{{ route('orang-tua.rapor.unduh', $anak) }}?kertas=A4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-[13px] font-semibold">Unduh A4</a>
                                <a href="{{ route('orang-tua.rapor.unduh', $anak) }}?kertas=F4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-[13px] font-semibold">F4</a>
                            @else
                                <p class="text-[13px] text-on-surface-variant">Rapor belum finalisasi. Hubungi wali kelas untuk info lebih lanjut.</p>
                            @endif
                        </div>
                        <p class="mt-2 text-[12px] text-on-surface-variant">Butuh bantuan? Hubungi wali kelas: {{ $anak->rombel->wali->name ?? '—' }}@if ($anak->rombel->wali && ! $anak->rombel->wali->is_active) (Nonaktif)@endif.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if ($anak && $anak->rombel)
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
                        chart: { type: 'area', height: ponsel ? 220 : 260, toolbar: { show: !ponsel }, zoom: { enabled: false } },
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

                var rekap = baca('grafik-rekap');
                if (rekap) {
                    var rd = rekap.data.data;
                    if (rd && rd.length > 0 && rd.some(function (r) { return r.jumlah > 0; })) {
                        new window.ApexCharts(rekap.el, {
                            chart: { type: 'donut', height: ponsel ? 200 : 240 },
                            series: rd.map(function (row) { return row.jumlah; }),
                            labels: rd.map(function (row) { return row.label; }),
                            legend: { position: 'bottom', fontSize: ponsel ? '12px' : '14px' },
                            dataLabels: { enabled: !ponsel },
                            plotOptions: { pie: { donut: { size: ponsel ? '60%' : '65%' } } },
                        }).render();
                    } else {
                        rekap.el.innerHTML = '<p class="text-on-surface-variant text-[13px] py-6 text-center">Belum ada data kehadiran.</p>';
                    }
                }
            });
        </script>
        @endpush
    @endif
</x-app-layout>
