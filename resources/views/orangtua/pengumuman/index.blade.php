<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Pengumuman</h2>
            </div>

            <div class="px-6 pb-6 space-y-3">
                @forelse ($pengumuman as $row)
                    <a href="{{ route('orang-tua.pengumuman.show', $row) }}" class="ui-soft-card block rounded-xl bg-surface-container-low p-4 hover:bg-surface-container transition-colors">
                        <div class="flex items-center gap-2">
                            @if ($row->pin)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-primary-fixed text-on-primary-fixed-variant">Disematkan</span>
                            @endif
                            <p class="font-bold text-on-surface text-[15px]">{{ $row->judul }}</p>
                        </div>
                        <p class="mt-1 text-[12px] text-on-surface-variant">{{ $row->tayang_at ? $row->tayang_at->locale('id')->isoFormat('D MMMM YYYY HH:mm') : 'Segera' }} &middot; {{ \Illuminate\Support\Str::limit(strip_tags($row->isi), 100) }}</p>
                    </a>
                @empty
                    <p class="text-sm text-on-surface-variant py-8 text-center">Belum ada pengumuman.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
