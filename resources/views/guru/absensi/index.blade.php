<x-app-layout>
    @if ($rombel)
        <div class="mb-4">
            @include('absensi._ekspor', ['url' => route('guru.absensi.ekspor'), 'rombelId' => $rombel->id])
        </div>
    @endif
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Absensi Harian</h2>
                <form method="get" action="{{ route('guru.absensi.index') }}" class="flex flex-wrap items-center gap-2">
                    <select name="rombel_id" onchange="this.form.submit()" class="border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                        @foreach ($rombels as $row)
                            <option value="{{ $row->id }}" @selected($rombel && $rombel->id === $row->id)>{{ $row->nama }} &middot; {{ $row->tahunAjaran->label_efektif }}</option>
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
                        @php($sudahDisimpan = $baris->contains(fn ($r) => $r['absensi'] !== null))
                        @if ($sudahDisimpan)
                            <div class="mb-4 rounded-xl bg-secondary-container text-on-secondary-container px-4 py-3 text-[13px]">
                                <strong>Absensi {{ $tanggal->format('d M Y') }} sudah disimpan.</strong> Anda sedang mengedit.
                            </div>
                        @endif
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
                                                @php($warnaNama = $row['absensi'] ? match ($row['absensi']->status) {
                                                    'sakit' => 'text-tertiary',
                                                    'izin' => 'text-secondary',
                                                    'alpa' => 'text-error',
                                                    default => 'text-on-surface',
                                                } : 'text-on-surface')
                                                <p class="font-semibold {{ $warnaNama }}">{{ $row['siswa']->nama }}@if ($row['absensi']) <span class="ml-1 px-1.5 py-0.5 text-[10px] font-bold rounded bg-surface-container text-on-surface-variant">Tersimpan</span>@endif</p>
                                                <p class="text-[11px] text-on-surface-variant">{{ $row['siswa']->jk === 'L' ? 'Laki-laki' : 'Perempuan' }}{{ $row['absensi']?->terverifikasi ? ' · Terverifikasi' : '' }}</p>
                                            </td>
                                                <td class="px-4 py-3 border-b border-surface-container text-on-surface-variant">{{ $row['siswa']->nis }}</td>
                                                <td class="px-4 py-3 border-b border-surface-container">
                                                    <div class="flex items-center justify-center gap-1">
                                                        @foreach (['hadir' => 'H', 'sakit' => 'S', 'izin' => 'I', 'alpa' => 'A'] as $nilai => $singkat)
                                                            <label class="cursor-pointer">
<input type="radio" name="presensi[{{ $row['siswa']->id }}][status]" data-siswa="{{ $row['siswa']->id }}" value="{{ $nilai }}" @checked(old('presensi.'.$row['siswa']->id.'.status', $row['absensi']?->status) === $nilai) @disabled($terkunci || ! $bolehIsi) class="sr-only absensi-radio">
                                                                <span class="absensi-span inline-flex items-center justify-center w-9 h-9 rounded-lg text-[13px] font-bold transition-colors bg-surface-container-low text-on-surface-variant {{ ($terkunci || ! $bolehIsi) ? 'opacity-60 pointer-events-none' : '' }}">{{ $singkat }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 border-b border-surface-container">
                                                    <input type="text" name="presensi[{{ $row['siswa']->id }}][catatan]" data-catatan-sumber="{{ $row['siswa']->id }}" value="{{ old('presensi.'.$row['siswa']->id.'.catatan', $row['absensi']->catatan ?? '') }}" placeholder="Catatan" @disabled($terkunci || ! $bolehIsi) class="block w-full text-[13px] border-outline-variant rounded-lg shadow-sm focus:border-primary focus:ring-primary">
                                                    <input type="file" name="bukti[{{ $row['siswa']->id }}]" accept=".pdf,.jpg,.jpeg,.png" @disabled($terkunci || ! $bolehIsi) class="mt-1 block w-full text-[12px] text-on-surface-variant file:mr-2 file:py-1 file:px-3 file:rounded-full file:border-0 file:bg-primary-fixed file:text-on-primary-fixed-variant file:text-[11px] file:font-semibold">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="sm:hidden space-y-2">
                                @foreach ($baris as $row)
                                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-3">
                                        @php($warnaNamaMobile = $row['absensi'] ? match ($row['absensi']->status) {
                                            'sakit' => 'text-tertiary',
                                            'izin' => 'text-secondary',
                                            'alpa' => 'text-error',
                                            default => 'text-on-surface',
                                        } : 'text-on-surface')
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="font-semibold {{ $warnaNamaMobile }} text-[14px] truncate">{{ $row['siswa']->nama }}@if ($row['absensi']) <span class="ml-1 px-1.5 py-0.5 text-[10px] font-bold rounded bg-surface-container text-on-surface-variant">Tersimpan</span>@endif</p>
                                                <p class="text-[11px] text-on-surface-variant">NIS {{ $row['siswa']->nis }}</p>
                                            </div>
                                            @if ($row['absensi'])
                                                <span class="text-[10px] font-bold uppercase text-on-surface-variant">{{ $row['absensi']->status }}</span>
                                            @endif
                                        </div>
                                        <div class="mt-2 grid grid-cols-4 gap-1.5">
                                            @foreach (['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa'] as $nilai => $label)
                                                <label class="cursor-pointer">
                                                    <input type="radio" data-siswa="{{ $row['siswa']->id }}" value="{{ $nilai }}" @checked(old('presensi.'.$row['siswa']->id.'.status', $row['absensi']?->status) === $nilai) @disabled($terkunci || ! $bolehIsi) class="sr-only absensi-radio">
                                                    <span class="absensi-span block text-center py-2 rounded-lg text-[12px] font-bold bg-surface-container-lowest text-on-surface-variant {{ ($terkunci || ! $bolehIsi) ? 'opacity-60 pointer-events-none' : '' }}">{{ $label }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        <input type="text" data-catatan-cermin="{{ $row['siswa']->id }}" value="{{ old('presensi.'.$row['siswa']->id.'.catatan', $row['absensi']->catatan ?? '') }}" placeholder="Catatan (opsional)" @disabled($terkunci || ! $bolehIsi) class="mt-2 block w-full text-[13px] border-outline-variant rounded-lg shadow-sm focus:border-primary focus:ring-primary">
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
        window.siakadPage(function () {
            function terapkanTampilan() {
                document.querySelectorAll('.absensi-radio').forEach(function (radio) {
                    var span = radio.nextElementSibling;
                    if (!span) return;
                    if (radio.checked) {
                        span.classList.remove('bg-surface-container-low', 'text-on-surface-variant', 'bg-surface-container-lowest');
                        span.classList.add('bg-primary', 'text-on-primary');
                    } else {
                        span.classList.remove('bg-primary', 'text-on-primary');
                        if (span.classList.contains('block')) {
                            span.classList.add('bg-surface-container-lowest', 'text-on-surface-variant');
                        } else {
                            span.classList.add('bg-surface-container-low', 'text-on-surface-variant');
                        }
                    }
                });
            }

            function pilihStatus(siswaId, nilai) {
                document.querySelectorAll('.absensi-radio[data-siswa="' + siswaId + '"]').forEach(function (radio) {
                    radio.checked = radio.value === nilai;
                });
            }

            function tautanCatatan(dari, kunci) {
                var sumber = document.querySelector('[data-catatan-sumber="' + kunci + '"]');
                var cermin = document.querySelector('[data-catatan-cermin="' + kunci + '"]');

                if (dari === 'sumber' && cermin) {
                    cermin.value = sumber.value;
                }

                if (dari === 'cermin' && sumber) {
                    sumber.value = cermin.value;
                }
            }

            terapkanTampilan();

            document.querySelectorAll('.absensi-radio').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    pilihStatus(radio.getAttribute('data-siswa'), radio.value);
                    terapkanTampilan();
                });
            });

            document.querySelectorAll('[data-catatan-sumber]').forEach(function (sumber) {
                sumber.addEventListener('input', function () {
                    tautanCatatan('sumber', sumber.getAttribute('data-catatan-sumber'));
                });
            });

            document.querySelectorAll('[data-catatan-cermin]').forEach(function (cermin) {
                cermin.addEventListener('input', function () {
                    tautanCatatan('cermin', cermin.getAttribute('data-catatan-cermin'));
                });
            });

            var tombol = document.getElementById('tandai-hadir');
            if (tombol) {
                tombol.addEventListener('click', function () {
                    document.querySelectorAll('.absensi-radio[value="hadir"]:not(:disabled)').forEach(function (radio) {
                        pilihStatus(radio.getAttribute('data-siswa'), 'hadir');
                    });
                    terapkanTampilan();
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
