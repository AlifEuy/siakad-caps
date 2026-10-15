<x-app-layout>
    <div class="w-full">
        <div class="bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Absensi Harian</h2>
                <form method="get" action="{{ route('guru.absensi.index') }}" class="flex flex-wrap items-center gap-2">
                    <select name="rombel_id" onchange="this.form.submit()" class="border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                        @foreach ($rombels as $row)
                            <option value="{{ $row->id }}" @selected($rombel && $rombel->id === $row->id)>{{ $row->nama }} &middot; {{ $row->tahunAjaran->nama }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" onchange="this.form.submit()" class="border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                </form>
            </div>

            @if (! $rombel)
                <p class="px-6 pb-6 text-sm text-on-surface-variant">Belum ada rombel yang bisa dikelola.</p>
            @elseif ($ditolak)
                <p class="mx-6 mb-6 rounded-xl bg-tertiary-fixed text-on-tertiary-fixed px-4 py-3 text-[13px]">{{ $ditolak }}</p>
            @else
                @if ($terkunci)
                <div class="mx-6 mb-6 rounded-xl bg-tertiary-fixed text-on-tertiary-fixed px-4 py-3 text-[13px]">
                    <span><strong>Terkunci.</strong> Hubungi Admin untuk membuka kunci bila perlu koreksi.</span>
                </div>
                @endif

                <div class="px-6 pb-6">
                    <div>
                        <form method="post" action="{{ route('guru.absensi.store') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="rombel_id" value="{{ $rombel->id }}">
                            <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">

                            <div class="hidden sm:block overflow-x-auto rounded-xl border border-surface-variant/60">
                                <table class="w-full text-sm border-collapse">
                                    <thead class="bg-surface-container-low">
                                        <tr>
                                            <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-left border-b border-surface-variant">No</th>
                                            <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-left border-b border-surface-variant">Siswa</th>
                                            <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-left border-b border-surface-variant">NIS</th>
                                            <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-center border-b border-surface-variant">Kehadiran</th>
                                            <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-left border-b border-surface-variant">Catatan / Bukti</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($baris as $i => $row)
                                            <tr class="hover:bg-surface-container-low/60">
                                                <td class="px-4 py-3 border-b border-surface-container text-on-surface-variant">{{ $i + 1 }}</td>
                                                <td class="px-4 py-3 border-b border-surface-container">
                                                    <p class="font-semibold text-on-surface">{{ $row['siswa']->nama }}</p>
                                                    <p class="text-[11px] text-on-surface-variant">{{ $row['siswa']->jk === 'L' ? 'Laki-laki' : 'Perempuan' }}{{ $row['absensi']?->terverifikasi ? ' · Terverifikasi' : '' }}</p>
                                                </td>
                                                <td class="px-4 py-3 border-b border-surface-container text-on-surface-variant">{{ $row['siswa']->nis }}</td>
                                                <td class="px-4 py-3 border-b border-surface-container">
                                                    <div class="flex items-center justify-center gap-1">
                                                        @foreach (['hadir' => 'H', 'sakit' => 'S', 'izin' => 'I', 'alpa' => 'A'] as $nilai => $singkat)
                                                            <label class="cursor-pointer">
                                                                <input type="radio" name="presensi[{{ $row['siswa']->id }}][status]" value="{{ $nilai }}" @checked(($row['absensi']->status ?? 'hadir') === $nilai) @disabled($terkunci || ! $bolehIsi) class="peer sr-only">
                                                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-[13px] font-bold transition-colors {{ ($row['absensi']->status ?? 'hadir') === $nilai ? ($nilai === 'hadir' ? 'bg-primary text-on-primary' : ($nilai === 'alpa' ? 'bg-error text-on-error' : 'bg-tertiary-container text-on-tertiary')) : 'bg-surface-container-low text-on-surface-variant' }} peer-checked:bg-primary peer-checked:text-on-primary {{ ($terkunci || ! $bolehIsi) ? 'opacity-60 pointer-events-none' : '' }}">{{ $singkat }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 border-b border-surface-container">
                                                    <input type="text" name="presensi[{{ $row['siswa']->id }}][catatan]" value="{{ old('presensi.'.$row['siswa']->id.'.catatan', $row['absensi']->catatan ?? '') }}" placeholder="Catatan" @disabled($terkunci || ! $bolehIsi) class="block w-full text-[13px] border-outline-variant rounded-lg shadow-sm focus:border-primary focus:ring-primary">
                                                    <input type="file" name="bukti[{{ $row['siswa']->id }}]" accept=".pdf,.jpg,.jpeg,.png" @disabled($terkunci || ! $bolehIsi) class="mt-1 block w-full text-[12px] text-on-surface-variant file:mr-2 file:py-1 file:px-3 file:rounded-full file:border-0 file:bg-primary-fixed file:text-on-primary-fixed-variant file:text-[11px] file:font-semibold">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="sm:hidden space-y-2">
                                @foreach ($baris as $row)
                                    <div class="rounded-xl bg-surface-container-low p-3">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="font-semibold text-on-surface text-[14px] truncate">{{ $row['siswa']->nama }}</p>
                                                <p class="text-[11px] text-on-surface-variant">NIS {{ $row['siswa']->nis }}</p>
                                            </div>
                                            @if ($row['absensi'])
                                                <span class="text-[10px] font-bold uppercase text-on-surface-variant">{{ $row['absensi']->status }}</span>
                                            @endif
                                        </div>
                                        <div class="mt-2 grid grid-cols-4 gap-1.5">
                                            @foreach (['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa'] as $nilai => $label)
                                                <label class="cursor-pointer">
                                                    <input type="radio" name="presensi[{{ $row['siswa']->id }}][status]" value="{{ $nilai }}" @checked(($row['absensi']->status ?? 'hadir') === $nilai) @disabled($terkunci || ! $bolehIsi) class="peer sr-only">
                                                    <span class="block text-center py-2 rounded-lg text-[12px] font-bold {{ ($row['absensi']->status ?? 'hadir') === $nilai ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant' }}">{{ $label }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        <input type="text" name="presensi[{{ $row['siswa']->id }}][catatan]" value="{{ old('presensi.'.$row['siswa']->id.'.catatan', $row['absensi']->catatan ?? '') }}" placeholder="Catatan (opsional)" @disabled($terkunci || ! $bolehIsi) class="mt-2 block w-full text-[13px] border-outline-variant rounded-lg shadow-sm focus:border-primary focus:ring-primary">
                                    </div>
                                @endforeach
                            </div>

                            @if ($bolehIsi && ! $terkunci && $baris->isNotEmpty())
                                <div class="mt-4 flex items-center gap-3">
                                    <button type="button" id="tandai-hadir" class="px-4 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Tandai Semua Hadir</button>
                                    <button type="submit" class="flex-1 py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow">Simpan Absensi ({{ $baris->count() }} siswa)</button>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tombol = document.getElementById('tandai-hadir');
            if (tombol) {
                tombol.addEventListener('click', function () {
                    document.querySelectorAll('input[type="radio"][value="hadir"]:not(:disabled)').forEach(function (radio) {
                        radio.checked = true;
                    });
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
