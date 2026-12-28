<x-app-layout>
    <div class="w-full space-y-4">
        @include('absensi._ekspor', ['url' => route('admin.absensi.ekspor'), 'rombels' => $baris->pluck('rombel'), 'rombelId' => null])
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Monitoring Absensi</h2>
                <form method="get" action="{{ route('admin.absensi.index') }}">
                    <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" onchange="this.form.submit()" class="border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                </form>
            </div>

            @if (! $bolehPilih)
                <p class="mx-6 mb-6 rounded-xl bg-tertiary-fixed text-on-tertiary-fixed px-4 py-3 text-[13px]">Tanggal di masa depan atau hari libur — tidak ada presensi.</p>
            @endif

            <table id="tabel-monitoring" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Rombel</th>
                        <th>Terisi</th>
                        <th>H</th>
                        <th>S</th>
                        <th>I</th>
                        <th>A</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($baris as $row)
                        <tr>
                            <td>{{ $row['rombel']->nama }}</td>
                            <td>{{ $row['terisi'] }}/{{ $row['total'] }}</td>
                            <td>{{ $row['hitungan']['hadir'] ?? 0 }}</td>
                            <td>{{ $row['hitungan']['sakit'] ?? 0 }}</td>
                            <td>{{ $row['hitungan']['izin'] ?? 0 }}</td>
                            <td>{{ $row['hitungan']['alpa'] ?? 0 }}</td>
                            <td>
                                @if (! $bolehPilih)
                                    <span class="text-on-surface-variant">—</span>
                                @elseif ($row['terkunci'])
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-tertiary-fixed text-on-tertiary-fixed">Terkunci</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">Terbuka</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.absensi.show', [$row['rombel'], $tanggal->format('Y-m-d')]) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Detail">
                                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                                    </a>
                                    @if ($bolehPilih && $row['terkunci'])
                                        <form method="post" action="{{ route('admin.absensi.buka') }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="rombel_id" value="{{ $row['rombel']->id }}">
                                            <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-green-600 hover:bg-green-50 transition-colors cursor-pointer" title="Buka Kunci">
                                                <span class="material-symbols-outlined text-[20px]">lock_open</span>
                                            </button>
                                        </form>
                                    @endif
                                    @if ($bolehPilih && ! $row['terkunci'])
                                        <form method="post" action="{{ route('admin.absensi.kunci') }}" class="inline" data-konfirmasi="Kunci presensi rombel ini?" data-judul="Kunci absensi?" data-ya="Ya, Kunci" data-varian="utama">
                                            @csrf
                                            <input type="hidden" name="rombel_id" value="{{ $row['rombel']->id }}">
                                            <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors cursor-pointer" title="Tutup Kunci">
                                                <span class="material-symbols-outlined text-[20px]">lock</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            initTabelData('#tabel-monitoring', 'Belum ada rombel.');
        });
    </script>
    @endpush
</x-app-layout>
