<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Kenaikan</h2>
            </div>

            <div class="px-6 pb-6 grid sm:grid-cols-2 gap-4">
                @forelse ($rombels as $rombel)
                    @php($info = $ringkasan[$rombel->id])
                    <a href="{{ route($ruteSidang, $rombel) }}" class="ui-soft-card block rounded-xl bg-surface-container-low p-4 hover:bg-surface-container transition-colors">
                        <div class="flex items-center justify-between">
                            <p class="font-bold text-on-surface text-[15px]">Kelas {{ $rombel->nama }}</p>
                            @if ($info['terkunci'] ?? false)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-green-100 text-green-800">Final</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-error-container text-on-error-container">Belum final</span>
                            @endif
                        </div>
                        <p class="mt-1 text-[12px] text-on-surface-variant">{{ $rombel->tahunAjaran->nama }} &middot; Semester {{ ucfirst($rombel->tahunAjaran->semester) }}</p>
                        <div class="mt-3 flex items-center gap-3 text-[12px] font-semibold">
                            <span class="px-2.5 py-1 rounded-full bg-green-100 text-green-800">Naik {{ $info['naik'] }}</span>
                            <span class="px-2.5 py-1 rounded-full bg-yellow-100 text-yellow-800">Pertimbangan {{ $info['pertimbangan'] }}</span>
                            <span class="px-2.5 py-1 rounded-full bg-error-container text-on-error-container">Tinggal {{ $info['tinggal'] }}</span>
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-on-surface-variant py-8 text-center sm:col-span-2">Belum ada rombel.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
