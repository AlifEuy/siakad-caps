<x-app-layout>
    @php
        $slug = ['rapor' => '', 'p5' => '-p5', 'rombel' => '-rombel'][$dokumen];
        $rutePratinjau = $konteks.'.rapor.pratinjau'.$slug;
        $ruteUnduh = $konteks.'.rapor.unduh'.$slug;
        $urlPratinjau = fn (string $kertas) => route($rutePratinjau, $params + ['kertas' => $kertas]);
        $urlPdf = route($ruteUnduh, $params + ['kertas' => $kertas, 'pratinjau' => 1]);
        $urlUnduh = route($ruteUnduh, $params + ['kertas' => $kertas]);
    @endphp

    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-4">
                <div>
                    <h2 class="text-[20px] font-bold text-on-surface">{{ $judul }}</h2>
                    <p class="text-[13px] text-on-surface-variant">{{ $subjudul }} &middot; Pratinjau sebelum unduh</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ $urlPratinjau('A4') }}" class="px-3 py-2 rounded-full text-sm font-semibold {{ $kertas === 'A4' ? 'bg-primary text-on-primary' : 'border border-outline-variant text-on-surface' }}">A4</a>
                    <a href="{{ $urlPratinjau('F4') }}" class="px-3 py-2 rounded-full text-sm font-semibold {{ $kertas === 'F4' ? 'bg-primary text-on-primary' : 'border border-outline-variant text-on-surface' }}">F4</a>
                    <a href="{{ $urlUnduh }}" class="px-4 py-2 rounded-full bg-primary text-on-primary text-sm font-semibold">Unduh {{ $kertas }}</a>
                    <a href="{{ $urlKembali }}" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Kembali</a>
                </div>
            </div>

            <div class="px-6 pb-6">
                <iframe src="{{ $urlPdf }}" title="Pratinjau {{ $judul }}" loading="lazy" class="w-full rounded-xl border border-surface-variant/60 bg-surface-container-low" style="height: 78vh"></iframe>
                <p class="mt-3 text-[12px] text-on-surface-variant">
                    Pratinjau memakai penampil PDF bawaan browser. Jika tidak tampil (mis. di ponsel),
                    <a href="{{ $urlPdf }}" target="_blank" rel="noopener" class="font-semibold text-primary hover:underline">buka PDF di tab baru</a>.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
