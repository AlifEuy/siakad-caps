<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading px-6 pt-6 mb-4">
                <div class="flex items-center gap-2">
                    @if ($pengumuman->pin)
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-primary-fixed text-on-primary-fixed-variant">Disematkan</span>
                    @endif
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-surface-container-low text-on-surface-variant">{{ \App\Models\Pengumuman::labelTarget($pengumuman->target) }}</span>
                </div>
                <h2 class="mt-1 text-[20px] font-bold text-on-surface break-words">{{ $pengumuman->judul }}</h2>
                <p class="text-[12px] text-on-surface-variant">{{ $pengumuman->tayang_at ? $pengumuman->tayang_at->locale('id')->isoFormat('D MMMM YYYY HH:mm') : 'Langsung tayang' }}</p>
            </div>

            <div class="px-6 pb-6">
                <div class="ui-soft-card rounded-xl bg-surface-container-low p-4 text-[14px] text-on-surface whitespace-pre-line break-words">{{ $pengumuman->isi }}</div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('admin.pengumuman.edit', $pengumuman) }}" class="px-4 py-2 rounded-full bg-primary text-on-primary text-sm font-semibold">Ubah</a>
                    <a href="{{ route('admin.pengumuman.index') }}" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">‹ Semua pengumuman</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
