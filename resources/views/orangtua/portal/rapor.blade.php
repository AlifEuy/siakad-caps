<x-app-layout>
    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Buku Rapor{{ $anak ? ' — '.$anak->nama : '' }}</h2>
                <div class="mt-3">
                    @include('orangtua.portal._nav')
                </div>
            </div>

            <div class="px-6 pb-6 space-y-3">
                @if ($anak && $anak->rombel)
                    <div class="rounded-xl bg-surface-container-low p-4">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <p class="font-bold text-on-surface text-[15px]">Kelas {{ $anak->rombel->nama }} — {{ $anak->rombel->tahunAjaran->nama }}</p>
                                <span class="mt-1 inline-block px-2 py-0.5 rounded-full text-[11px] font-bold bg-primary-fixed text-on-primary-fixed-variant">Terbaru</span>
                            </div>
                        </div>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="{{ route('orang-tua.rapor.show', $anak) }}" class="px-4 py-2 rounded-full bg-primary text-on-primary text-[13px] font-semibold">Lihat Online</a>
                            <a href="{{ route('orang-tua.rapor.unduh', $anak) }}?kertas=A4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-[13px] font-semibold">Unduh A4</a>
                            <a href="{{ route('orang-tua.rapor.unduh-p5', $anak) }}?kertas=A4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-[13px] font-semibold">Rapor P5</a>
                        </div>
                    </div>
                @endif

                @foreach ($arsip as $riwayat)
                    @if ($riwayat->tahun_ajaran_id === $aktifId)
                        @continue
                    @endif
                    <div class="rounded-xl bg-surface-container-low p-4">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <p class="font-bold text-on-surface text-[15px]">Kelas {{ $riwayat->asal->nama }} — {{ $riwayat->tahunAjaran->nama }}</p>
                                <span class="mt-1 inline-block px-2 py-0.5 rounded-full text-[11px] font-bold bg-surface-container text-on-surface-variant">Arsip · {{ \App\Models\Kenaikan::labelKeputusan($riwayat->keputusan) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
