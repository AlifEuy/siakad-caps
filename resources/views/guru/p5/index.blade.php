<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Nilai P5</h2>
            </div>

            <div class="px-6 pb-6">
                @if ($projeks->isEmpty())
                    <p class="rounded-xl bg-surface-container-low px-4 py-3 text-[13px] text-on-surface-variant">Belum ada projek P5 yang bisa dinilai. Minta admin membuat projek atau menugaskan sebagai pembina.</p>
                @endif
                <div class="grid sm:grid-cols-2 gap-3 mb-4">
                    <div>
                        <x-input-label for="projek_id" value="Projek" />
                        <select id="projek_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                            @foreach ($projeks as $item)
                                <option value="{{ $item->id }}" @selected($projek && $projek->id === $item->id)>{{ \App\Models\ProjekP5::labelTema($item->tema) }} — {{ \Illuminate\Support\Str::limit($item->judul, 40) }} &middot; {{ $item->tahunAjaran->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="rombel_id" value="Rombel" />
                        <select id="rombel_id" class="mt-1 block w-full border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                            @foreach ($rombels as $item)
                                <option value="{{ $item->id }}" @selected($rombel && $rombel->id === $item->id)>{{ $item->nama }} &middot; {{ $projek?->tahunAjaran->label ?? $item->tahunAjaran->label_efektif }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div id="hasil-p5">
                    @include('pantau._tabel_p5', ['mode' => 'input', 'ruteSimpan' => 'guru.p5.store'])
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            var projek = document.getElementById('projek_id');
            var rombel = document.getElementById('rombel_id');
            var hasil = document.getElementById('hasil-p5');

            function buildQuery() {
                var params = new URLSearchParams();
                if (projek && projek.value) params.set('projek_id', projek.value);
                if (rombel && rombel.value) params.set('rombel_id', rombel.value);
                return params.toString();
            }

            function sinkron() {
                document.querySelectorAll('input.sinkron-projek').forEach(function (el) { if (projek) el.value = projek.value; });
                document.querySelectorAll('input.sinkron-rombel').forEach(function (el) { if (rombel) el.value = rombel.value; });
            }

            function reload() {
                var motionLoad = window.uiMotion ? window.uiMotion.loading(hasil) : null;
                window.siakadFetch('{{ route('guru.p5.table') }}?' + buildQuery())
                    .then(function (response) {
                        if (!response.ok) throw new Error('Gagal memuat data (' + response.status + ')');
                        return response.text();
                    })
                    .then(function (html) {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.replace(html); else hasil.innerHTML = html;
                        history.replaceState(null, '', '{{ route('guru.p5.index') }}?' + buildQuery());
                        sinkron();
                    })
                    .catch(function () {
                        if (motionLoad && !motionLoad.current()) return;
                        if (motionLoad) motionLoad.finish();
                        hasil.innerHTML = '<p class="text-error text-sm py-8 text-center">Gagal memuat data. Coba lagi.</p>';
                    });
            }

            [projek, rombel].forEach(function (el) {
                if (el) el.addEventListener('change', reload);
            });
            sinkron();
        });
    </script>
    @endpush
</x-app-layout>
