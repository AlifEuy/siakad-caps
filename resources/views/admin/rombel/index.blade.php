<x-app-layout>

    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Daftar Rombel</h2>
                <a href="{{ route('admin.rombel.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Rombel</a>
            </div>
            <div class="grid sm:grid-cols-3 gap-3 px-6 mb-4">
                <div>
                    <x-input-label for="tahun_ajaran_id" value="Tahun ajaran" />
                    <select id="tahun_ajaran_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                        @foreach ($tahuns as $tahun)
                            <option value="{{ $tahun->id }}" @selected((int) $tahunId === (int) $tahun->id)>{{ $tahun->label_efektif }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div id="hasil-rombel">
                @include('admin.rombel._table')
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            var tahun = document.getElementById('tahun_ajaran_id');
            var hasil = document.getElementById('hasil-rombel');

            function buildQuery() {
                var params = new URLSearchParams();
                if (tahun && tahun.value) params.set('tahun_ajaran_id', tahun.value);
                return params.toString();
            }

            function reload() {
                var motionLoad = window.uiMotion ? window.uiMotion.loading(hasil) : null;
                window.siakadFetch('{{ route('admin.rombel.table') }}?' + buildQuery())
                    .then(function (response) {
                        if (!response.ok) throw new Error('Gagal memuat data (' + response.status + ')');
                        return response.text();
                    })
                    .then(function (html) {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.replace(html); else hasil.innerHTML = html;
                        history.replaceState(null, '', '{{ route('admin.rombel.index') }}?' + buildQuery());
                        initTabelData('#tabel-rombel', 'Belum ada rombel.');
                    })
                    .catch(function () {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.finish();
                        hasil.innerHTML = '<p class="text-error text-sm py-8 text-center">Gagal memuat data. Coba lagi.</p>';
                    });
            }

            if (tahun) tahun.addEventListener('change', reload);
            initTabelData('#tabel-rombel', 'Belum ada rombel.');
        });
    </script>
    @endpush
</x-app-layout>
