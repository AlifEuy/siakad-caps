<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Jadwal Mengajar Saya</h2>
                <p class="text-[13px] text-on-surface-variant">Seluruh mapel yang Anda ampu lintas rombel.</p>
            </div>

            <div class="px-6 pb-6 grid xl:grid-cols-2 gap-4">
                @foreach ($hariAktif as $hari)
                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                        <p class="font-bold text-on-surface text-[15px] capitalize">{{ $hari }}</p>
                        <div class="mt-3 space-y-2">
                            @forelse (($mengajar[$hari] ?? collect()) as $sel)
                                <div class="ui-card ui-schedule-item flex items-center gap-3 rounded-xl bg-surface-container-lowest p-3 shadow-sm">
                                    <span class="text-[12px] font-bold text-primary whitespace-nowrap">{{ substr($sel->jam_mulai, 0, 5) }}–{{ substr($sel->jam_selesai, 0, 5) }}</span>
                                    <div class="min-w-0 flex-1">
                                        <p class="font-semibold text-on-surface text-[14px]">{{ $sel->mapel->nama }}</p>
                                        <p class="text-[12px] text-on-surface-variant">Kelas {{ $sel->rombel->nama }} &middot; {{ $sel->rombel->tahunAjaran->label_efektif }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-[13px] text-on-surface-variant py-4 text-center">Tidak mengajar hari ini.</p>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
