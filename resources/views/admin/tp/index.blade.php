<x-app-layout>
    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">TP &amp; KKTP</h2>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.cp.index') }}" class="text-sm font-semibold text-primary hover:underline">Kelola Acuan CP</a>
                    <select id="mapel_id" class="border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                        <option value="">Semua mapel</option>
                        @foreach ($mapels as $mapel)
                            <option value="{{ $mapel->id }}" @selected($dipilih == $mapel->id)>{{ $mapel->kode }} — {{ $mapel->nama }}</option>
                        @endforeach
                    </select>
                    <a href="{{ route('admin.tp.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah TP</a>
                </div>
            </div>
            <div id="hasil-tp">
                @include('admin.tp._table')
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var mapel = document.getElementById('mapel_id');
            var hasil = document.getElementById('hasil-tp');

            function buildQuery() {
                var params = new URLSearchParams();
                if (mapel && mapel.value) params.set('mapel_id', mapel.value);
                return params.toString();
            }

            function initTabelTp() {
                initTabelData('#tabel-tp', 'Belum ada TP.');
            }

            function reload() {
                fetch('{{ route('admin.tp.table') }}?' + buildQuery())
                    .then(function (response) {
                        if (!response.ok) throw new Error('Gagal memuat data (' + response.status + ')');
                        return response.text();
                    })
                    .then(function (html) {
                        hasil.innerHTML = html;
                        history.replaceState(null, '', '{{ route('admin.tp.index') }}?' + buildQuery());
                        initTabelTp();
                    })
                    .catch(function () {
                        hasil.innerHTML = '<p class="text-error text-sm py-8 text-center">Gagal memuat data. Coba lagi.</p>';
                    });
            }

            if (mapel) mapel.addEventListener('change', reload);
            initTabelTp();
        });
    </script>
    @endpush
</x-app-layout>
