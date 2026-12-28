<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">TP &amp; KKTP</h2>
                <div class="flex items-center gap-3">
                    <select id="mapel_id" class="border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                        <option value="">Semua mapel</option>
                        @foreach ($mapels as $mapel)
                            <option value="{{ $mapel->id }}" @selected($dipilih == $mapel->id)>{{ $mapel->kode }} — {{ $mapel->nama }}</option>
                        @endforeach
                    </select>
                    <a href="{{ route('guru.tp.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah TP</a>
                </div>
            </div>
            <div id="hasil-tp">
                @if ($mapels->isEmpty())
                    <p class="px-6 pb-2 text-[13px] text-on-surface-variant">Belum ada mapel yang diampu. Minta admin menugaskan mapel di menu Jadwal.</p>
                @endif
                @include('guru.tp._table')
            </div>
        </div>

        <div class="ui-card mt-4 bg-surface-container-lowest rounded-xl shadow p-6">
            <p class="font-bold text-on-surface text-[15px]">Acuan CP (read-only)</p>
            <div class="mt-3 space-y-3">
                @forelse ($cp as $row)
                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                        <p class="text-[12px] font-bold text-primary">{{ $row->mapel->kode }} &middot; Fase {{ $row->fase }}</p>
                        <p class="mt-1 text-[13px] text-on-surface">{{ $row->teks }}</p>
                    </div>
                @empty
                    <p class="text-[13px] text-on-surface-variant">Belum ada acuan CP. Minta Admin menambahkannya.</p>
                @endforelse
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            var mapel = document.getElementById('mapel_id');
            var hasil = document.getElementById('hasil-tp');

            function buildQuery() {
                var params = new URLSearchParams();
                if (mapel && mapel.value) params.set('mapel_id', mapel.value);
                return params.toString();
            }

            function initTabelTp() {
                initTabelData('#tabel-tp-guru', 'Belum ada TP.');
            }

            function reload() {
                var motionLoad = window.uiMotion ? window.uiMotion.loading(hasil) : null;
                window.siakadFetch('{{ route('guru.tp.table') }}?' + buildQuery())
                    .then(function (response) {
                        if (!response.ok) throw new Error('Gagal memuat data (' + response.status + ')');
                        return response.text();
                    })
                    .then(function (html) {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.replace(html); else hasil.innerHTML = html;
                        history.replaceState(null, '', '{{ route('guru.tp.index') }}?' + buildQuery());
                        initTabelTp();
                    })
                    .catch(function () {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.finish();
                        hasil.innerHTML = '<p class="text-error text-sm py-8 text-center">Gagal memuat data. Coba lagi.</p>';
                    });
            }

            if (mapel) mapel.addEventListener('change', reload);
            initTabelTp();
        });
    </script>
    @endpush
</x-app-layout>
