<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex items-center justify-between px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Daftar Pengguna</h2>
                <a href="{{ route('admin.pengguna.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Pengguna</a>
            </div>

            @if (session('kredensial'))
                <div class="mx-6 mb-4 rounded-xl bg-secondary-container text-on-secondary-container p-6 shadow">
                    <p class="font-bold text-[15px]">Kredensial diterbitkan — teruskan manual ke pengguna:</p>
                    <p class="mt-2 text-sm">Username: <strong>{{ session('kredensial')['username'] }}</strong></p>
                    <p class="text-sm">Password: <strong>{{ session('kredensial')['password'] }}</strong></p>
                </div>
            @endif

            <div class="grid sm:grid-cols-2 gap-3 px-6 mb-4">
                <div>
                    <x-input-label for="peran" value="Peran" />
                    <select id="peran" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                        <option value="">Semua peran</option>
                        @foreach (\App\Support\Peran::LABELS as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(($filter['peran'] ?? null) === $nilai)>{{ $label }}</option>
                        @endforeach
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
            </div>
            <div id="hasil-pengguna">
                @include('admin.pengguna._table')
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            var peran = document.getElementById('peran');
            var status = document.getElementById('status');
            var hasil = document.getElementById('hasil-pengguna');

            function buildQuery() {
                var params = new URLSearchParams();
                if (peran && peran.value) params.set('peran', peran.value);
                if (status && status.value) params.set('status', status.value);
                return params.toString();
            }

            function reload() {
                var motionLoad = window.uiMotion ? window.uiMotion.loading(hasil) : null;
                window.siakadFetch('{{ route('admin.pengguna.table') }}?' + buildQuery())
                    .then(function (response) {
                        if (!response.ok) throw new Error('Gagal memuat data (' + response.status + ')');
                        return response.text();
                    })
                    .then(function (html) {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.replace(html); else hasil.innerHTML = html;
                        history.replaceState(null, '', '{{ route('admin.pengguna.index') }}?' + buildQuery());
                        initTabelData('#tabel-pengguna', 'Belum ada pengguna.');
                    })
                    .catch(function () {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.finish();
                        hasil.innerHTML = '<p class="text-error text-sm py-8 text-center">Gagal memuat data. Coba lagi.</p>';
                    });
            }

            [peran, status].forEach(function (el) {
                if (el) el.addEventListener('change', reload);
            });
            initTabelData('#tabel-pengguna', 'Belum ada pengguna.');
        });
    </script>
    @endpush
</x-app-layout>