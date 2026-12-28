<x-app-layout>
    <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
        <div class="ui-card lg:col-span-3 bg-surface-container-lowest rounded-xl shadow overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <div>
                    <h2 class="text-[20px] font-bold text-on-surface">Absensi {{ $rombel->nama }}</h2>
                    <p class="text-[13px] text-on-surface-variant">{{ $tanggal->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
                </div>
                @if ($terkunci)
                    <span class="px-2.5 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-[11px] font-bold">Terkunci</span>
                @else
                    <span class="px-2.5 py-1 rounded-full bg-green-100 text-green-800 text-[11px] font-bold">Terbuka</span>
                @endif
            </div>
            <table id="tabel-absensi" class="w-full text-sm">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>NIS</th>
                        <th>Status</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($baris as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $row['siswa']->nama }}</td>
                            <td>{{ $row['siswa']->nis }}</td>
                            <td>
                                @if ($row['absensi'])
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $row['absensi']->status === 'hadir' ? 'bg-primary-fixed text-on-primary-fixed-variant' : ($row['absensi']->status === 'alpa' ? 'bg-error-container text-on-error-container' : 'bg-tertiary-fixed text-on-tertiary-fixed') }}">{{ ucfirst($row['absensi']->status) }}</span>
                                @else
                                    <span class="text-on-surface-variant">—</span>
                                @endif
                            </td>
                            <td>{{ $row['absensi']->catatan ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="lg:col-span-2 space-y-4">
            @include('absensi._ekspor', ['url' => route('admin.absensi.ekspor'), 'rombels' => collect([$rombel]), 'rombelId' => $rombel->id])
            <div class="ui-card bg-surface-container-lowest rounded-xl shadow p-6">
                <p class="font-bold text-on-surface text-[15px]">Kunci Presensi</p>
                <p class="mt-1 text-[13px] text-on-surface-variant">Wali Kelas menginput; Admin memegang kendali kunci.</p>
                <div class="mt-4 flex gap-3">
                    @if ($terkunci)
                        <form method="post" action="{{ route('admin.absensi.buka') }}">
                            @csrf
                            <input type="hidden" name="rombel_id" value="{{ $rombel->id }}">
                            <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
                            <button type="submit" class="px-5 py-2.5 rounded-full bg-primary text-on-primary text-sm font-semibold">Buka Kunci</button>
                        </form>
                    @else
                        <form method="post" action="{{ route('admin.absensi.kunci') }}" data-konfirmasi="Kunci presensi rombel ini?" data-judul="Kunci absensi?" data-ya="Ya, Kunci" data-varian="utama">
                            @csrf
                            <input type="hidden" name="rombel_id" value="{{ $rombel->id }}">
                            <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
                            <button type="submit" class="px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Tutup Kunci</button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="ui-card bg-surface-container-lowest rounded-xl shadow p-6">
                <div class="flex items-center justify-between">
                    <p class="font-bold text-on-surface text-[15px]">Ringkasan Bulan Ini</p>
                    <span class="text-[12px] text-on-surface-variant">{{ $rekap['total'] }} catatan</span>
                </div>
                <div class="mt-3 grid grid-cols-4 gap-2 text-center">
                    <div class="ui-soft-card rounded-lg bg-surface-container-low p-2"><p class="text-[11px] text-on-surface-variant">Hadir</p><p class="font-bold text-on-surface">{{ $rekap['hadir'] }}</p></div>
                    <div class="ui-soft-card rounded-lg bg-surface-container-low p-2"><p class="text-[11px] text-on-surface-variant">Sakit</p><p class="font-bold text-on-surface">{{ $rekap['sakit'] }}</p></div>
                    <div class="ui-soft-card rounded-lg bg-surface-container-low p-2"><p class="text-[11px] text-on-surface-variant">Izin</p><p class="font-bold text-on-surface">{{ $rekap['izin'] }}</p></div>
                    <div class="ui-soft-card rounded-lg bg-surface-container-low p-2"><p class="text-[11px] text-on-surface-variant">Alpa</p><p class="font-bold text-error">{{ $rekap['alpa'] }}</p></div>
                </div>
                @if ($rekap['perhatian']->isNotEmpty())
                    <p class="mt-4 font-bold text-error text-[13px]">Perlu Perhatian (Alpa ≥ 2)</p>
                    <ul class="mt-2 space-y-1.5">
                        @foreach ($rekap['perhatian'] as $item)
                            <li class="ui-soft-card flex items-center justify-between text-[13px] rounded-lg bg-surface-container-low px-3 py-2">
                                <span class="font-semibold text-on-surface">{{ $item['siswa']->nama }}</span>
                                <span class="text-error font-bold">Alpa {{ $item['alpa'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="ui-card bg-surface-container-lowest rounded-xl shadow p-6">
                <p class="font-bold text-on-surface text-[15px]">Riwayat</p>
                <ul class="mt-3 space-y-2.5">
                    @forelse ($logs as $log)
                        <li class="flex gap-2.5 text-[12px]">
                            <span class="w-2 h-2 rounded-full mt-1 flex-shrink-0 {{ $log->aksi === 'terkunci_otomatis' ? 'bg-tertiary-container' : 'bg-primary' }}"></span>
                            <div>
                                <p class="font-semibold text-on-surface">{{ ['dibuka' => 'Dibuka', 'disimpan' => 'Disimpan', 'terkunci_otomatis' => 'Terkunci otomatis', 'dikunci' => 'Dikunci manual', 'dibuka_admin' => 'Dibuka Admin'][$log->aksi] ?? $log->aksi }}</p>
                                <p class="text-on-surface-variant">{{ $log->created_at->format('H:i') }} WIB{{ $log->user ? ' · '.$log->user->name : ' · Sistem' }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="text-[12px] text-on-surface-variant">Belum ada aktivitas.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        window.siakadPage(function () {
            initTabelData('#tabel-absensi', 'Belum ada data presensi.');
        });
    </script>
    @endpush
</x-app-layout>
