<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading px-6 pt-6 mb-4">
                @if ($pengumuman->pin)
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-primary-fixed text-on-primary-fixed-variant">Disematkan</span>
                @endif
                <h2 class="mt-1 text-[20px] font-bold text-on-surface break-words">{{ $pengumuman->judul }}</h2>
                <p class="text-[12px] text-on-surface-variant">{{ $pengumuman->tayang_at ? $pengumuman->tayang_at->locale('id')->isoFormat('D MMMM YYYY HH:mm') : 'Segera' }}</p>
            </div>

            <div class="px-6 pb-6">
                <div class="ui-soft-card rounded-xl bg-surface-container-low p-4 text-[14px] text-on-surface whitespace-pre-line break-words">{{ $pengumuman->isi }}</div>
                <a href="{{ route('orang-tua.pengumuman.index') }}" class="mt-4 inline-block text-primary text-sm font-semibold hover:underline">‹ Semua pengumuman</a>
            </div>
        </div>
    </div>
</x-app-layout>
