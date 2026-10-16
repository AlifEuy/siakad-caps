<x-app-layout>
    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Halo, {{ Auth::user()->name }}</h2>
                <div class="mt-3">
                    @include('orangtua.portal._nav')
                </div>
            </div>

            <div class="px-6 pb-6 space-y-4">
                <div class="rounded-xl bg-surface-container-low p-4">
                    <p class="font-bold text-on-surface text-[15px]">{{ $anak->nama }}</p>
                    <p class="mt-1 text-[13px] text-on-surface-variant">NIS {{ $anak->nis }} &middot; Kelas {{ $anak->rombel->nama }} &middot; Wali: {{ $anak->rombel->wali->name ?? '—' }}@if ($anak->rombel->wali && ! $anak->rombel->wali->is_active) (Nonaktif)@endif</p>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="rounded-xl bg-surface-container-low p-4">
                        <p class="font-bold text-on-surface text-[14px]">Presensi Hari Ini</p>
                        <p class="mt-1 text-[15px] text-on-surface">{{ $hadirHariIni ? ucfirst($hadirHariIni) : 'Belum ada catatan' }}</p>
                    </div>
                    <div class="rounded-xl bg-surface-container-low p-4">
                        <p class="font-bold text-on-surface text-[14px]">Rekap Semester</p>
                        <p class="mt-1 text-[13px] text-on-surface">Sakit <strong>{{ $laporan['presensi']['sakit'] }}</strong> &middot; Izin <strong>{{ $laporan['presensi']['izin'] }}</strong> &middot; Alpa <strong>{{ $laporan['presensi']['alpa'] }}</strong></p>
                    </div>
                </div>

                <div class="rounded-xl bg-surface-container-low p-4">
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-on-surface text-[14px]">Nilai Terbaru per Mapel</p>
                        <a href="{{ route('orang-tua.nilai.index', ['anak_id' => $anak->id]) }}" class="text-primary text-[13px] font-semibold hover:underline">Semua ›</a>
                    </div>
                    <div class="mt-2 space-y-2">
                        @forelse ($laporan['mapel'] as $row)
                            <div class="flex items-center gap-3">
                                <p class="w-32 shrink-0 font-semibold text-on-surface text-[13px] truncate">{{ $row['mapel']->nama }}</p>
                                <div class="h-2 flex-1 rounded-full bg-surface-container overflow-hidden">
                                    <div class="h-full bg-primary-container rounded-full" style="width: {{ $row['nilai'] ?? 0 }}%;"></div>
                                </div>
                                <span class="w-10 text-right font-bold text-on-surface text-[13px]">{{ $row['nilai'] ?? '—' }}</span>
                            </div>
                        @empty
                            <p class="text-[13px] text-on-surface-variant">Belum ada nilai.</p>
                        @endforelse
                    </div>
                </div>

                @if ($ppdb->isNotEmpty())
                    <div class="rounded-xl bg-surface-container-low p-4">
                        <p class="font-bold text-on-surface text-[14px]">Status PPDB</p>
                        <div class="mt-2 space-y-1.5 text-[13px]">
                            @foreach ($ppdb as $daftar)
                                <p class="text-on-surface">{{ $daftar->nama }} — <strong>{{ ucfirst(str_replace('_', ' ', $daftar->status)) }}</strong> <span class="text-on-surface-variant">({{ $daftar->periode->nama }})</span></p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="rounded-xl bg-surface-container-low p-4">
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-on-surface text-[14px]">Pengumuman</p>
                        <a href="{{ route('orang-tua.pengumuman.index') }}" class="text-primary text-[13px] font-semibold hover:underline">Semua ›</a>
                    </div>
                    <div class="mt-2 space-y-2">
                        @forelse ($pengumuman as $row)
                            <a href="{{ route('orang-tua.pengumuman.show', $row) }}" class="block text-[13px] font-semibold text-on-surface hover:underline">{{ $row->judul }}</a>
                        @empty
                            <p class="text-[13px] text-on-surface-variant">Belum ada pengumuman.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-xl bg-surface-container-low p-4">
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-on-surface text-[14px]">Buku Rapor</p>
                        <a href="{{ route('orang-tua.buku-rapor.index', ['anak_id' => $anak->id]) }}" class="text-primary text-[13px] font-semibold hover:underline">Semua ›</a>
                    </div>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <a href="{{ route('orang-tua.rapor.show', $anak) }}" class="px-4 py-2 rounded-full bg-primary text-on-primary text-[13px] font-semibold">Lihat Online</a>
                        <a href="{{ route('orang-tua.rapor.unduh', $anak) }}?kertas=A4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-[13px] font-semibold">Unduh A4</a>
                        <a href="{{ route('orang-tua.rapor.unduh', $anak) }}?kertas=F4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-[13px] font-semibold">F4</a>
                    </div>
                    <p class="mt-2 text-[12px] text-on-surface-variant">Butuh bantuan? Hubungi wali kelas: {{ $anak->rombel->wali->name ?? '—' }}@if ($anak->rombel->wali && ! $anak->rombel->wali->is_active) (Nonaktif)@endif.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
