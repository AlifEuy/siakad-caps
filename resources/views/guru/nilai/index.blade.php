<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Penilaian</h2>
                <div class="flex items-center gap-2 text-sm font-semibold">
                    <a href="{{ route('guru.nilai.index', ['tab' => 'input'] + request()->only(['mapel_id', 'rombel_id', 'tp_id'])) }}" class="px-4 py-2 rounded-full {{ $tab === 'input' ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant' }}">Input Nilai</a>
                    <a href="{{ route('guru.nilai.index', ['tab' => 'leger'] + request()->only(['mapel_id', 'rombel_id', 'tp_id'])) }}" class="px-4 py-2 rounded-full {{ $tab === 'leger' ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant' }}">Leger Formatif</a>
                </div>
            </div>

            <div class="px-6 pb-6">
                @if ($mapels->isEmpty())
                    <p class="rounded-xl bg-surface-container-low px-4 py-3 text-[13px] text-on-surface-variant">Belum ada jadwal mengajar untuk akun ini. Minta admin menugaskan mapel dan rombel di menu Jadwal.</p>
                @endif
                <div class="grid sm:grid-cols-3 gap-3 mb-4">
                    <div>
                        <x-input-label for="mapel_id" value="Mata Pelajaran" />
                        <select id="mapel_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                            @foreach ($mapels as $item)
                                <option value="{{ $item->id }}" @selected($mapel && $mapel->id === $item->id)>{{ $item->kode }} — {{ $item->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="rombel_id" value="Rombel" />
                        <select id="rombel_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                            @foreach ($rombels as $item)
                                <option value="{{ $item->id }}" @selected($rombel && $rombel->id === $item->id)>{{ $item->nama }} &middot; {{ $item->tahunAjaran->label_efektif }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="tp_id" value="TP" />
                        <select id="tp_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                            @foreach ($tps as $item)
                                <option value="{{ $item->id }}" @selected($tp && $tp->id === $item->id)>Fase {{ $item->fase }} · {{ \Illuminate\Support\Str::limit($item->kompetensi, 40) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div id="hasil-nilai">
                    @include('guru.nilai._table')
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            var mapel = document.getElementById('mapel_id');
            var rombel = document.getElementById('rombel_id');
            var tp = document.getElementById('tp_id');
            var hasil = document.getElementById('hasil-nilai');

            function buildQuery() {
                var params = new URLSearchParams();
                if (mapel && mapel.value) params.set('mapel_id', mapel.value);
                if (rombel && rombel.value) params.set('rombel_id', rombel.value);
                if (tp && tp.value) params.set('tp_id', tp.value);
                params.set('tab', '{{ $tab }}');
                return params.toString();
            }

            function sinkron() {
                document.querySelectorAll('input.sinkron-tp').forEach(function (el) { if (tp) el.value = tp.value; });
                document.querySelectorAll('input.sinkron-rombel').forEach(function (el) { if (rombel) el.value = rombel.value; });
            }

            function reload() {
                var motionLoad = window.uiMotion ? window.uiMotion.loading(hasil) : null;
                window.siakadFetch('{{ route('guru.nilai.table') }}?' + buildQuery())
                    .then(function (response) {
                        if (!response.ok) throw new Error('Gagal memuat data (' + response.status + ')');
                        return response.text();
                    })
                    .then(function (html) {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.replace(html); else hasil.innerHTML = html;
                        history.replaceState(null, '', '{{ route('guru.nilai.index') }}?' + buildQuery());
                        sinkron();
                    })
                    .catch(function () {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.finish();
                        hasil.innerHTML = '<p class="text-error text-sm py-8 text-center">Gagal memuat data. Coba lagi.</p>';
                    });
            }

            function reloadTpOptions() {
                return window.siakadFetch('{{ route('guru.nilai.tp-options') }}?' + buildQuery())
                    .then(function (response) {
                        if (!response.ok) throw new Error('Gagal memuat TP');
                        return response.text();
                    })
                    .then(function (html) {
                        if (tp) tp.innerHTML = html;
                    });
            }

            if (tp) tp.addEventListener('change', reload);
            if (rombel) rombel.addEventListener('change', function () {
                reloadTpOptions().catch(function () {}).finally(reload);
            });
            if (mapel) mapel.addEventListener('change', function () {
                reloadTpOptions().catch(function () {}).finally(reload);
            });
            sinkron();
        });
    </script>
    @endpush
</x-app-layout>
