<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <div>
                    <h2 class="text-[20px] font-bold text-on-surface">Rekap Absensi Kelas Ampu</h2>
                    <p class="text-[13px] text-on-surface-variant">Bulan {{ $tanggal->locale('id')->isoFormat('MMMM YYYY') }}</p>
                </div>
                <form method="get" action="{{ route('guru.absensi.index') }}">
                    <input type="month" name="bulan" value="{{ $tanggal->format('Y-m') }}" onchange="this.form.submit()" class="border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                </form>
            </div>

            <div class="px-6 pb-6 grid sm:grid-cols-2 gap-4">
                @forelse ($ringkasan as $row)
                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                        <p class="font-bold text-on-surface text-[15px]">Kelas {{ $row['rombel']->nama }}</p>
                        <p class="text-[12px] text-on-surface-variant">{{ $row['rombel']->tahunAjaran->label_efektif }}</p>
                        <div class="mt-3 grid grid-cols-4 gap-2 text-center">
                            <div class="ui-card rounded-lg bg-surface-container-lowest p-2"><p class="text-[11px] text-on-surface-variant">Hadir</p><p class="font-bold text-on-surface">{{ $row['hitungan']['hadir'] ?? 0 }}</p></div>
                            <div class="ui-card rounded-lg bg-surface-container-lowest p-2"><p class="text-[11px] text-on-surface-variant">Sakit</p><p class="font-bold text-on-surface">{{ $row['hitungan']['sakit'] ?? 0 }}</p></div>
                            <div class="ui-card rounded-lg bg-surface-container-lowest p-2"><p class="text-[11px] text-on-surface-variant">Izin</p><p class="font-bold text-on-surface">{{ $row['hitungan']['izin'] ?? 0 }}</p></div>
                            <div class="ui-card rounded-lg bg-surface-container-lowest p-2"><p class="text-[11px] text-on-surface-variant">Alpa</p><p class="font-bold text-error">{{ $row['hitungan']['alpa'] ?? 0 }}</p></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-on-surface-variant py-8 text-center sm:col-span-2">Belum ada kelas yang Anda ampu.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
