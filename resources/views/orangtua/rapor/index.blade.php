<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Rapor Anak</h2>
            </div>

            <div class="px-6 pb-6 grid sm:grid-cols-2 gap-4">
                @forelse ($anak as $siswa)
                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                        <p class="font-bold text-on-surface text-[15px]">{{ $siswa->nama }}</p>
                        <p class="mt-1 text-[12px] text-on-surface-variant">{{ $siswa->rombel ? 'Kelas '.$siswa->rombel->nama.' · '.$siswa->rombel->tahunAjaran->label_efektif : 'Arsip rapor' }}</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="{{ route('orang-tua.rapor.unduh', $siswa) }}?kertas=A4" class="px-4 py-2 rounded-full bg-primary text-on-primary text-[13px] font-semibold">Rapor A4</a>
                            <a href="{{ route('orang-tua.rapor.unduh', $siswa) }}?kertas=F4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-[13px] font-semibold">F4</a>
                            <a href="{{ route('orang-tua.rapor.unduh-p5', $siswa) }}?kertas=A4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-[13px] font-semibold">P5 A4</a>
                            <a href="{{ route('orang-tua.rapor.unduh-p5', $siswa) }}?kertas=F4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-[13px] font-semibold">P5 F4</a>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-on-surface-variant py-8 text-center sm:col-span-2">Belum ada data anak tertaut.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
