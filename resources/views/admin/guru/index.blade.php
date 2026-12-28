<x-app-layout>

    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Daftar Guru</h2>
                <a href="{{ route('admin.guru.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Guru</a>
            </div>
            <div class="grid sm:grid-cols-3 gap-3 px-6 mb-4">
                <div>
                    <x-input-label for="tipe" value="Tipe" />
                    <select id="tipe" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                        <option value="">Semua tipe</option>
                        <option value="guru_kelas" @selected(($filter['tipe'] ?? null) === 'guru_kelas')>Guru Kelas</option>
                        <option value="guru_mapel" @selected(($filter['tipe'] ?? null) === 'guru_mapel')>Guru Mapel</option>
                    </select>
                </div>
                <div>
                    <x-input-label for="status" value="Status" />
                    <select id="status" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                        <option value="">Semua status</option>
                        <option value="aktif" @selected(($filter['status'] ?? null) === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(($filter['status'] ?? null) === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>
                <div>
                    <x-input-label for="tahun_ajaran_id" value="Bertugas tahun" />
                    <select id="tahun_ajaran_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                        <option value="">Semua tahun</option>
                        @foreach ($tahuns as $tahun)
                            <option value="{{ $tahun->id }}" @selected((string) ($filter['tahun_ajaran_id'] ?? '') === (string) $tahun->id)>{{ $tahun->label_efektif }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div id="hasil-guru">
                @include('admin.guru._table')
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            var tipe = document.getElementById('tipe');
            var status = document.getElementById('status');
            var tahun = document.getElementById('tahun_ajaran_id');
            var hasil = document.getElementById('hasil-guru');

            function buildQuery() {
                var params = new URLSearchParams();
                if (tipe && tipe.value) params.set('tipe', tipe.value);
                if (status && status.value) params.set('status', status.value);
                if (tahun && tahun.value) params.set('tahun_ajaran_id', tahun.value);
                return params.toString();
            }

            function reload() {
                var motionLoad = window.uiMotion ? window.uiMotion.loading(hasil) : null;
                window.siakadFetch('{{ route('admin.guru.table') }}?' + buildQuery())
                    .then(function (response) {
                        if (!response.ok) throw new Error('Gagal memuat data (' + response.status + ')');
                        return response.text();
                    })
                    .then(function (html) {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.replace(html); else hasil.innerHTML = html;
                        history.replaceState(null, '', '{{ route('admin.guru.index') }}?' + buildQuery());
                        initTabelData('#tabel-guru', 'Belum ada guru.');
                    })
                    .catch(function () {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.finish();
                        hasil.innerHTML = '<p class="text-error text-sm py-8 text-center">Gagal memuat data. Coba lagi.</p>';
                    });
            }

            [tipe, status, tahun].forEach(function (el) {
                if (el) el.addEventListener('change', reload);
            });
            initTabelData('#tabel-guru', 'Belum ada guru.');
        });
    </script>
    @endpush
</x-app-layout>
