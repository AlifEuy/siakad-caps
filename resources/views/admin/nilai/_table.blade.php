@if ($tab === 'leger')
    <div class="overflow-x-auto rounded-xl border border-surface-variant/60">
        <table class="w-full text-sm border-collapse">
            <thead class="bg-surface-container-low">
                <tr>
                    <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-left border-b border-surface-variant">Siswa</th>
                    @foreach ($tps as $kolom)
                        <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-center border-b border-surface-variant">TP {{ $kolom->urutan }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($baris as $row)
                    <tr class="hover:bg-surface-container-low/60">
                        <td class="px-4 py-3 border-b border-surface-container font-semibold text-on-surface">{{ $row['siswa']->nama }}</td>
                        @foreach ($tps as $kolom)
                            <td class="px-4 py-3 border-b border-surface-container text-center">{{ $matriks[$row['siswa']->id][$kolom->id] ?? '—' }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td colspan="{{ $tps->count() + 1 }}" class="px-4 py-8 text-center text-on-surface-variant text-sm">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@else
    @if (! $tp || ! $rombel)
        <p class="text-sm text-on-surface-variant py-8 text-center">Pilih mapel, rombel, dan TP dulu.</p>
    @else
        <div class="grid lg:grid-cols-5 gap-4 items-start">
            <div class="lg:col-span-3">
                <p class="mb-3 rounded-xl bg-surface-container-low px-4 py-2.5 text-[12px] text-on-surface-variant">Mode pantau: admin tidak menginput nilai. Penginputan dilakukan wali kelas / guru mapel pengampu.</p>
                <div class="overflow-x-auto rounded-xl border border-surface-variant/60">
                    <table class="w-full text-sm border-collapse">
                        <thead class="bg-surface-container-low">
                            <tr>
                                <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-left border-b border-surface-variant">Siswa</th>
                                <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-center border-b border-surface-variant">Formatif</th>
                                <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-center border-b border-surface-variant">Sumatif</th>
                                <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-center border-b border-surface-variant">Akhir</th>
                                <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-left border-b border-surface-variant">Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($baris as $row)
                                <tr class="hover:bg-surface-container-low/60">
                                    <td class="px-4 py-3 border-b border-surface-container">
                                        <p class="font-semibold text-on-surface">{{ $row['siswa']->nama }}</p>
                                        <p class="text-[11px] text-on-surface-variant">NIS {{ $row['siswa']->nis }}</p>
                                    </td>
                                    <td class="px-4 py-3 border-b border-surface-container text-center">{{ $row['nilai']->formatif ?? '—' }}</td>
                                    <td class="px-4 py-3 border-b border-surface-container text-center">{{ $row['nilai']->sumatif ?? '—' }}</td>
                                    <td class="px-4 py-3 border-b border-surface-container text-center">
                                        @if ($row['nilai']?->akhir() !== null)
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[12px] font-bold {{ $row['nilai']->tuntas($tp->kktp?->ambang) ? 'bg-primary-fixed text-on-primary-fixed-variant' : 'bg-error-container text-on-error-container' }}">{{ $row['nilai']->akhir() }}</span>
                                        @else
                                            <span class="text-outline-variant">—</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border-b border-surface-container text-[13px]">{{ $row['nilai']->deskripsi ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-4">
                <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-on-surface text-[15px]">Keterisian</p>
                        <span class="text-[12px] text-on-surface-variant">{{ $keterisian['terisi'] }}/{{ $keterisian['total'] }}</span>
                    </div>
                    <div class="mt-2 h-2 rounded-full bg-surface-container overflow-hidden">
                        <div class="h-full bg-primary-container rounded-full" style="width: {{ $keterisian['total'] > 0 ? round($keterisian['terisi'] / $keterisian['total'] * 100) : 0 }}%;"></div>
                    </div>
                    <p class="mt-2 text-[12px] text-on-surface-variant">Ambang KKTP: {{ $tp->kktp?->ambang ?? '—' }}</p>
                </div>
                <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                    <p class="font-bold text-on-surface text-[15px]">Distribusi Level</p>
                    <div class="mt-2 space-y-1.5 text-[13px]">
                        @foreach ([['Sangat Baik', 'sangat_baik'], ['Baik', 'baik'], ['Cukup', 'cukup'], ['Perlu Bimbingan', 'perlu_bimbingan']] as [$label, $kunci])
                            <div class="flex items-center justify-between">
                                <span class="text-on-surface-variant">{{ $label }}</span>
                                <span class="font-bold text-on-surface">{{ $distribusi[$kunci] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="ui-soft-card rounded-xl bg-surface-container-low p-4 text-[12px] text-on-surface-variant">
                    Nilai akhir hanya dari sumatif. Formatif tercatat untuk pembinaan dan tampil di Leger.
                </div>
            </div>
        </div>
    @endif
@endif
