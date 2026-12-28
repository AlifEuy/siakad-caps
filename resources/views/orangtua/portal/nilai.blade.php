<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Nilai &amp; Perkembangan — {{ $anak->nama }}</h2>
                <div class="mt-3">
                    @include('orangtua.portal._nav')
                </div>
            </div>

            <div class="px-6 pb-6 space-y-3">
                @forelse ($laporan['mapel'] as $row)
                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                        <div class="flex items-center justify-between gap-2">
                            <p class="font-bold text-on-surface text-[15px]">{{ $row['mapel']->nama }}</p>
                            @if ($row['nilai'] === null || $row['ambang'] === null)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-surface-container text-on-surface-variant">Belum dinilai</span>
                            @elseif ($row['nilai'] >= $row['ambang'])
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-primary-fixed text-on-primary-fixed-variant">Tuntas · {{ $row['nilai'] }}</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-error-container text-on-error-container">Belum tuntas · {{ $row['nilai'] }}</span>
                            @endif
                        </div>
                        <div class="mt-2 h-2 rounded-full bg-surface-container overflow-hidden">
                            <div class="h-full bg-primary-container rounded-full" style="width: {{ $row['nilai'] ?? 0 }}%;"></div>
                        </div>
                        <p class="mt-2 text-[13px] text-on-surface">{{ $row['deskripsi'] ?? 'Belum ada deskripsi.' }}</p>
                    </div>
                @empty
                    <p class="text-sm text-on-surface-variant py-8 text-center">Belum ada nilai.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
