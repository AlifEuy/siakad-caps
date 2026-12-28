<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <div>
                    <h2 class="text-[20px] font-bold text-on-surface">Rapor Semester</h2>
                    @if (($konteks ?? '') === 'admin')
                        <p class="mt-1 text-[13px] text-on-surface-variant">Lengkap belum berarti final. Finalisasi dilakukan oleh Guru Kelas melalui menu Rapor; Admin hanya dapat membuka kunci rapor yang sudah final.</p>
                    @else
                        <p class="mt-1 text-[13px] text-on-surface-variant">Lengkap belum berarti final. Buka rombel lalu klik Finalisasi untuk mengunci rapor.</p>
                    @endif
                </div>
            </div>

            <div class="px-6 pb-6 grid sm:grid-cols-2 gap-4">
                @forelse ($rombels as $rombel)
                    @php($info = $progres[$rombel->id])
                    <a href="{{ route($ruteRombel, $rombel) }}" class="ui-soft-card block rounded-xl bg-surface-container-low p-4 hover:bg-surface-container transition-colors">
                        <div class="flex items-center justify-between gap-2">
                            <p class="font-bold text-on-surface text-[15px]">Kelas {{ $rombel->nama }}</p>
                            @if ($info['terkunci'])
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-primary-fixed text-on-primary-fixed-variant">Final</span>
                            @elseif ($info['siap'] === $info['total'] && $info['total'] > 0)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-primary-fixed text-on-primary-fixed-variant">Siap difinalisasi</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-error-container text-on-error-container">Kurang</span>
                            @endif
                        </div>
                        <p class="mt-1 text-[12px] text-on-surface-variant">{{ $rombel->tahunAjaran->nama }} &middot; Semester {{ ucfirst($rombel->tahunAjaran->semester) }}</p>
                        <div class="mt-3 h-2 rounded-full bg-surface-container overflow-hidden">
                            <div class="h-full bg-primary-container rounded-full" style="width: {{ $info['total'] > 0 ? round($info['siap'] / $info['total'] * 100) : 0 }}%;"></div>
                        </div>
                        <p class="mt-1.5 text-[12px] text-on-surface-variant">{{ $info['siap'] }}/{{ $info['total'] }} siswa siap</p>
                    </a>
                @empty
                    <p class="text-sm text-on-surface-variant py-8 text-center sm:col-span-2">Belum ada rombel.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
