<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Nilai Ekstrakurikuler</h2>
            </div>

            <div class="px-6 pb-6">
                @if ($ekskuls->isEmpty())
                    <p class="rounded-xl bg-surface-container-low px-4 py-3 text-[13px] text-on-surface-variant">Belum ada kegiatan yang bisa dinilai. Minta admin menugaskan sebagai pembina.</p>
                @endif
                <div class="grid sm:grid-cols-2 gap-3 mb-4">
                    <div>
                        <x-input-label for="ekskul_id" value="Kegiatan" />
                        <select id="ekskul_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                            @foreach ($ekskuls as $item)
                                <option value="{{ $item->id }}" @selected($ekskul && $ekskul->id === $item->id)>{{ $item->nama }} ({{ ucfirst($item->jenis) }})</option>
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
                </div>
                <div id="hasil-ekskul">
                    @include('pantau._tabel_ekskul', ['mode' => 'input', 'ruteSimpan' => 'guru.ekskul.store'])
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            var ekskul = document.getElementById('ekskul_id');
            var rombel = document.getElementById('rombel_id');
            var hasil = document.getElementById('hasil-ekskul');

            function buildQuery() {
                var params = new URLSearchParams();
                if (ekskul && ekskul.value) params.set('ekskul_id', ekskul.value);
                if (rombel && rombel.value) params.set('rombel_id', rombel.value);
                return params.toString();
            }

            function sinkron() {
                document.querySelectorAll('input.sinkron-ekskul').forEach(function (el) { if (ekskul) el.value = ekskul.value; });
                document.querySelectorAll('input.sinkron-rombel').forEach(function (el) { if (rombel) el.value = rombel.value; });
            }

            function reload() {
                var motionLoad = window.uiMotion ? window.uiMotion.loading(hasil) : null;
                window.siakadFetch('{{ route('guru.ekskul.table') }}?' + buildQuery())
                    .then(function (response) {
                        if (!response.ok) throw new Error('Gagal memuat data (' + response.status + ')');
                        return response.text();
                    })
                    .then(function (html) {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.replace(html); else hasil.innerHTML = html;
                        history.replaceState(null, '', '{{ route('guru.ekskul.index') }}?' + buildQuery());
                        sinkron();
                    })
                    .catch(function () {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.finish();
                        hasil.innerHTML = '<p class="text-error text-sm py-8 text-center">Gagal memuat data. Coba lagi.</p>';
                    });
            }

            [ekskul, rombel].forEach(function (el) {
                if (el) el.addEventListener('change', reload);
            });
            sinkron();
        });
    </script>
    @endpush
</x-app-layout>
