<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Buku Rapor{{ $anak ? ' — '.$anak->nama : '' }}</h2>
                <div class="mt-3">
                    @include('orangtua.portal._nav')
                </div>
            </div>

            <div class="px-6 pb-6 space-y-4">
                @if (! $anak)
                    @include('orangtua.portal.kosong', ['semua' => $semua, 'anak' => null, 'pesan' => 'Belum ada anak terdaftar.'])
                @elseif (! $rombelAktif)
                    @include('orangtua.portal.kosong', ['semua' => $semua, 'anak' => null, 'pesan' => 'Belum ada rombel anak pada tahun ajaran aktif. Arsip rapor tersedia di bawah.'])
                @else
                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                        <p class="font-bold text-on-surface text-[15px]">{{ $anak->nama }}</p>
                        <p class="mt-1 text-[13px] text-on-surface-variant">NIS {{ $anak->nis }} &middot; Kelas {{ $anak->rombel->nama }} &middot; {{ $anak->rombel->tahunAjaran->label_efektif }} &middot; Wali: {{ $anak->rombel->wali->name ?? '—' }}@if ($anak->rombel->wali && ! $anak->rombel->wali->is_active) (Nonaktif)@endif</p>
                    </div>

                    {{-- Rapor terbaru (semester berjalan) --}}
                    <div class="ui-card rounded-xl bg-surface-container-lowest shadow p-5">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <p class="font-bold text-on-surface text-[15px]">Kelas {{ $anak->rombel->nama }} — {{ $anak->rombel->tahunAjaran->label_efektif }}</p>
                                <span class="mt-1 inline-block px-2 py-0.5 rounded-full text-[11px] font-bold bg-primary-fixed text-on-primary-fixed-variant">Terbaru</span>
                            </div>
                            @if ($raporTerkunci)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-green-100 text-green-800">Final</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-surface-container-high text-on-surface-variant">Belum final</span>
                            @endif
                        </div>

                        @if (! empty($catatan))
                            <div class="ui-soft-card mt-3 rounded-xl bg-surface-container-low p-3">
                                <p class="text-[11px] uppercase tracking-wider text-outline font-semibold">Catatan Wali Kelas</p>
                                <p class="mt-1 text-[13px] text-on-surface">{{ $catatan }}</p>
                            </div>
                        @endif

                        <div class="mt-3 flex flex-wrap gap-2">
                            @if ($raporTerkunci)
                                <a href="{{ route('orang-tua.rapor.show', ['siswa' => $anak->id, 'periode' => $periodeRapor]) }}" class="px-4 py-2 rounded-full bg-primary text-on-primary text-[13px] font-semibold">Lihat Online</a>
                                <a href="{{ route('orang-tua.rapor.unduh', ['siswa' => $anak->id, 'periode' => $periodeRapor]) }}&kertas=A4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-[13px] font-semibold">Unduh A4</a>
                                <a href="{{ route('orang-tua.rapor.unduh', ['siswa' => $anak->id, 'periode' => $periodeRapor]) }}&kertas=F4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-[13px] font-semibold">F4</a>
                                <a href="{{ route('orang-tua.rapor.unduh-p5', ['siswa' => $anak->id, 'periode' => $periodeRapor]) }}&kertas=A4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-[13px] font-semibold">Rapor P5</a>
                            @else
                                <p class="text-[13px] text-on-surface-variant">Rapor belum finalisasi. Hubungi wali kelas untuk info lebih lanjut.</p>
                            @endif
                        </div>
                    </div>

                    {{-- Arsip (tahun ajaran sebelumnya) --}}
                    @php($arsipTampil = $arsip->reject(fn ($r) => $r->tahun_ajaran_id === $aktifId))
                    @if ($arsipTampil->isNotEmpty())
                        <div class="ui-card rounded-xl bg-surface-container-lowest shadow p-5">
                            <p class="font-bold text-on-surface text-[15px] mb-3">Arsip Rapor</p>
                            <div class="space-y-3">
                                @foreach ($arsipTampil as $riwayat)
                                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                                        <div class="flex items-center justify-between gap-2">
                                            <div>
                                                <p class="font-bold text-on-surface text-[14px]">Kelas {{ $riwayat->asal?->nama ?? '—' }} — {{ $riwayat->tahunAjaran?->nama ?? '—' }}</p>
                                                <div class="mt-1 flex items-center gap-2">
                                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-surface-container text-on-surface-variant">Arsip</span>
                                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold
                                                        @if ($riwayat->keputusan === 'lulus') bg-green-100 text-green-800
                                                        @elseif ($riwayat->keputusan === 'naik') bg-primary-fixed text-on-primary-fixed-variant
                                                        @else bg-surface-container-high text-on-surface-variant
                                                        @endif">
                                                        {{ \App\Models\Kenaikan::labelKeputusan($riwayat->keputusan) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="ui-soft-card rounded-xl bg-surface-container-low p-4 text-center">
                            <p class="text-[13px] text-on-surface-variant">Belum ada arsip rapor.</p>
                        </div>
                    @endif
                @endif
                @if ($anak)
                    @include('rapor._arsip', ['dokumenArsip' => $dokumenArsip])
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
