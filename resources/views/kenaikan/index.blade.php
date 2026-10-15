<x-app-layout>
    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Kenaikan Kelas</h2>
            </div>

            <div class="px-6 pb-6 grid sm:grid-cols-2 gap-4">
                @forelse ($rombels as $rombel)
                    @php($info = $ringkasan[$rombel->id])
                    <a href="{{ route($ruteSidang, $rombel) }}" class="block rounded-xl bg-surface-container-low p-4 hover:bg-surface-container transition-colors">
                        <p class="font-bold text-on-surface text-[15px]">Kelas {{ $rombel->nama }}</p>
                        <p class="mt-1 text-[12px] text-on-surface-variant">{{ $rombel->tahunAjaran->nama }} &middot; Semester {{ ucfirst($rombel->tahunAjaran->semester) }}</p>
                        <div class="mt-3 flex items-center gap-3 text-[12px] font-semibold">
                            <span class="px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed-variant">Naik {{ $info['naik'] }}</span>
                            <span class="px-2.5 py-1 rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface">Pertimbangan {{ $info['pertimbangan'] }}</span>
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
