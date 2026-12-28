<x-app-layout>
    @php($paramsRapor = $paramsRapor ?? ($konteks === 'orang-tua' ? ['siswa' => $laporan['siswa']->id] : ['rombel' => $laporan['rombel']->id, 'siswa' => $laporan['siswa']->id]))
    @php($periodeParams = isset($periodeRapor) ? ['periode' => $periodeRapor] : [])
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <div>
                    <h2 class="text-[20px] font-bold text-on-surface">Rapor P5 — {{ $laporan['siswa']->nama }}</h2>
                    <p class="text-[13px] text-on-surface-variant">Kelas {{ $laporan['rombel']->nama }} &middot; {{ $laporan['tahun']->nama }} {{ ucfirst($laporan['tahun']->semester) }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route($konteks.'.rapor.pratinjau-p5', $paramsRapor + ['kertas' => 'A4'] + $periodeParams) }}" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Pratinjau</a>
                    <a href="{{ route($konteks.'.rapor.unduh-p5', $paramsRapor + ['kertas' => 'A4'] + $periodeParams) }}" class="px-4 py-2 rounded-full bg-primary text-on-primary text-sm font-semibold">Unduh A4</a>
                    <a href="{{ route($konteks.'.rapor.unduh-p5', $paramsRapor + ['kertas' => 'F4'] + $periodeParams) }}" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">F4</a>
                    <a href="{{ route($konteks.'.rapor.show', $paramsRapor + $periodeParams) }}" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">‹ Rapor Utama</a>
                </div>
            </div>

            <div class="px-6 pb-6 space-y-6">
                @forelse ($laporan['p5'] as $row)
                    <section class="rounded-xl border border-surface-variant/60 p-4">
                        <p class="text-[12px] font-bold text-primary">{{ \App\Models\ProjekP5::labelTema($row['projek']->tema) }}</p>
                        <h3 class="font-bold text-on-surface text-[15px]">{{ $row['projek']->judul }}</h3>
                        @if ($row['projek']->deskripsi)
                            <p class="mt-1 text-[13px] text-on-surface-variant">{{ $row['projek']->deskripsi }}</p>
                        @endif
                        <div class="mt-3 overflow-x-auto rounded-xl border border-surface-variant/60">
                            <table class="w-full text-sm border-collapse">
                                <tbody>
                                    <tr><td class="px-4 py-2 border-b border-surface-container text-on-surface-variant w-40">Capaian</td><td class="px-4 py-2 border-b border-surface-container font-bold text-on-surface">{{ $row['predikat'] ? $row['predikat'].' — '.\App\Models\NilaiP5::labelPredikat($row['predikat']) : '—' }}</td></tr>
                                    <tr><td class="px-4 py-2 text-on-surface-variant">Narasi</td><td class="px-4 py-2 text-on-surface text-[13px]">{{ $row['deskripsi'] ?? '—' }}</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </section>
                @empty
                    <p class="text-sm text-on-surface-variant py-8 text-center">Belum ada projek P5 semester ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
