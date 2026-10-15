<x-app-layout>
    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <div>
                    <h2 class="text-[20px] font-bold text-on-surface">Rapor — {{ $laporan['siswa']->nama }}</h2>
                    <p class="text-[13px] text-on-surface-variant">Kelas {{ $laporan['rombel']->nama }} &middot; {{ $laporan['tahun']->nama }} {{ ucfirst($laporan['tahun']->semester) }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route($konteks.'.rapor.unduh', [$laporan['rombel'], $laporan['siswa']]) }}?kertas=A4" class="px-4 py-2 rounded-full bg-primary text-on-primary text-sm font-semibold">Unduh A4</a>
                    <a href="{{ route($konteks.'.rapor.unduh', [$laporan['rombel'], $laporan['siswa']]) }}?kertas=F4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">F4</a>
                    <a href="{{ route($konteks.'.rapor.show-p5', [$laporan['rombel'], $laporan['siswa']]) }}" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Rapor P5 ›</a>
                </div>
            </div>

            <div class="px-6 pb-6 space-y-6">
                <section>
                    <h3 class="font-bold text-on-surface text-[15px] mb-2">A. Identitas Peserta Didik</h3>
                    <div class="overflow-x-auto rounded-xl border border-surface-variant/60">
                        <table class="w-full text-sm border-collapse">
                            <tbody>
                                <tr><td class="px-4 py-2 border-b border-surface-container text-on-surface-variant w-40">Nama</td><td class="px-4 py-2 border-b border-surface-container font-semibold text-on-surface">{{ $laporan['siswa']->nama }}</td></tr>
                                <tr><td class="px-4 py-2 border-b border-surface-container text-on-surface-variant">NIS / NISN</td><td class="px-4 py-2 border-b border-surface-container text-on-surface">{{ $laporan['siswa']->nis }} / {{ $laporan['siswa']->nisn ?? '—' }}</td></tr>
                                <tr><td class="px-4 py-2 border-b border-surface-container text-on-surface-variant">Kelas / Fase</td><td class="px-4 py-2 border-b border-surface-container text-on-surface">{{ $laporan['rombel']->nama }} (tingkat {{ $laporan['rombel']->tingkat }})</td></tr>
                                <tr><td class="px-4 py-2 text-on-surface-variant">Semester</td><td class="px-4 py-2 text-on-surface">{{ $laporan['tahun']->nama }} — {{ ucfirst($laporan['tahun']->semester) }}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section>
                    <h3 class="font-bold text-on-surface text-[15px] mb-2">B. Nilai Hasil Belajar</h3>
                    <div class="overflow-x-auto rounded-xl border border-surface-variant/60">
                        <table class="w-full text-sm border-collapse">
                            <thead class="bg-surface-container-low">
                                <tr>
                                    <th class="px-4 py-2 text-left text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Muatan Pelajaran</th>
                                    <th class="px-4 py-2 text-center text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-surface-variant w-20">Nilai</th>
                                    <th class="px-4 py-2 text-left text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($laporan['mapel'] as $row)
                                    <tr>
                                        <td class="px-4 py-2 border-b border-surface-container font-semibold text-on-surface">{{ $row['mapel']->nama }}</td>
                                        <td class="px-4 py-2 border-b border-surface-container text-center font-bold text-on-surface">{{ $row['nilai'] ?? '—' }}</td>
                                        <td class="px-4 py-2 border-b border-surface-container text-[13px] text-on-surface">{{ $row['deskripsi'] ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-4 py-6 text-center text-on-surface-variant text-sm">Belum ada nilai.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <section>
                    <h3 class="font-bold text-on-surface text-[15px] mb-2">C. Ekstrakurikuler</h3>
                    <div class="overflow-x-auto rounded-xl border border-surface-variant/60">
                        <table class="w-full text-sm border-collapse">
                            <thead class="bg-surface-container-low">
                                <tr>
                                    <th class="px-4 py-2 text-left text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Kegiatan</th>
                                    <th class="px-4 py-2 text-center text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-surface-variant w-32">Predikat</th>
                                    <th class="px-4 py-2 text-left text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-surface-variant">Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($laporan['ekskul'] as $row)
                                    <tr>
                                        <td class="px-4 py-2 border-b border-surface-container font-semibold text-on-surface">{{ $row['ekskul']->nama }} <span class="text-[11px] font-normal text-on-surface-variant">({{ ucfirst($row['ekskul']->jenis) }})</span></td>
                                        <td class="px-4 py-2 border-b border-surface-container text-center text-on-surface">{{ $row['predikat'] ?? '—' }}</td>
                                        <td class="px-4 py-2 border-b border-surface-container text-[13px] text-on-surface">{{ $row['deskripsi'] ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-4 py-6 text-center text-on-surface-variant text-sm">Belum ada kegiatan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <div class="grid sm:grid-cols-2 gap-6">
                    <section>
                        <h3 class="font-bold text-on-surface text-[15px] mb-2">D. Ketidakhadiran</h3>
                        <div class="rounded-xl border border-surface-variant/60 px-4 py-3 text-sm text-on-surface">
                            Sakit: <strong>{{ $laporan['presensi']['sakit'] }}</strong> &middot; Izin: <strong>{{ $laporan['presensi']['izin'] }}</strong> &middot; Alpa: <strong>{{ $laporan['presensi']['alpa'] }}</strong>
                        </div>
                    </section>
                    @if ($laporan['keputusan'])
                        <section>
                            <h3 class="font-bold text-on-surface text-[15px] mb-2">E. Keputusan</h3>
                            <div class="rounded-xl border border-surface-variant/60 px-4 py-3 text-sm text-on-surface">{{ $laporan['keputusan'] }}</div>
                        </section>
                    @endif
                </div>

                <section>
                    <h3 class="font-bold text-on-surface text-[15px] mb-2">F. Catatan Wali Kelas</h3>
                    <div class="rounded-xl border border-surface-variant/60 px-4 py-3 text-sm text-on-surface">{{ $laporan['catatan'] ?? '—' }}</div>
                </section>

                <section>
                    <h3 class="font-bold text-on-surface text-[15px] mb-2">G. Pengesahan</h3>
                    <div class="rounded-xl border border-surface-variant/60 px-4 py-3 text-[13px] text-on-surface-variant">
                        {{ $laporan['pengesahan']['tanggal'] }} — Orang tua: {{ $laporan['pengesahan']['ortu']->name ?? '—' }} &middot; Wali kelas: {{ $laporan['pengesahan']['wali']->name ?? '—' }}{{ $laporan['pengesahan']['wali']->nip ?? '' ? ' (NIP '.$laporan['pengesahan']['wali']->nip.')' : '' }} &middot; Kepala sekolah: {{ $laporan['pengesahan']['kepala'] ?? '—' }}
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
