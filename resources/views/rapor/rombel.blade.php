<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <div>
                    <h2 class="text-[20px] font-bold text-on-surface">Rapor Kelas {{ $rombel->nama }}</h2>
                    <p class="text-[13px] text-on-surface-variant">{{ $rombel->tahunAjaran->nama }} &middot; Semester {{ ucfirst($rombel->tahunAjaran->semester) }} &middot; {{ $siap['siap'] }}/{{ $siap['total'] }} siap</p>
                </div>
                <div class="flex items-center gap-2">
                    @if ($terkunci)
                        <span class="px-4 py-2 rounded-full bg-primary-fixed text-on-primary-fixed-variant text-sm font-semibold">Sudah Final</span>
                        @if ($konteks === 'admin')
                            <form method="post" action="{{ route('admin.rapor.buka', $rombel) }}" class="inline" data-konfirmasi="Membuka kunci memungkinkan perubahan nilai kembali." data-judul="Buka kunci rapor?" data-ya="Ya, Buka" data-varian="bahaya">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Buka Kunci</button>
                            </form>
                        @endif
                    @elseif ($konteks === 'guru')
                        <form method="post" action="{{ route('guru.rapor.finalisasi', $rombel) }}" class="inline" data-konfirmasi="Finalisasi mengunci seluruh nilai rombel ini." data-judul="Finalisasi rapor?" data-ya="Ya, Finalisasi">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-full bg-primary text-on-primary text-sm font-semibold">Finalisasi</button>
                        </form>
                    @endif
                    <a href="{{ route($konteks.'.rapor.pratinjau-rombel', $rombel) }}?kertas=A4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Pratinjau Kolektif</a>
                    <a href="{{ route($konteks.'.rapor.unduh-rombel', $rombel) }}?kertas=A4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Unduh Kolektif A4</a>
                    <a href="{{ route($konteks.'.rapor.unduh-rombel', $rombel) }}?kertas=F4" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">F4</a>
                </div>
            </div>

            <div class="px-6 pb-6 space-y-4">
                @include('rapor._arsip', ['dokumenArsip' => $dokumenArsip])
                @if (session('kekurangan'))
                    <div class="rounded-xl bg-error-container p-4">
                        <p class="font-bold text-on-error-container text-[14px]">Finalisasi diblokir — lengkapi dulu:</p>
                        <ul class="mt-2 space-y-1 text-[13px] text-on-error-container list-disc pl-5">
                            @foreach (session('kekurangan') as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($siap['umum'] !== [])
                    <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                        <p class="font-bold text-on-surface text-[14px]">Catatan rombel</p>
                        <ul class="mt-2 space-y-1 text-[13px] text-on-surface-variant list-disc pl-5">
                            @foreach ($siap['umum'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="catatan" class="rounded-xl border border-surface-variant/60 p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-on-surface text-[15px]">Catatan Wali</p>
                        <span class="text-[12px] text-on-surface-variant">{{ $catatanBaris->count() }} siswa</span>
                    </div>
                    @include('pantau._tabel_catatan', [
                        'mode' => ($konteks === 'guru' && ! $terkunci) ? 'input' : 'pantau',
                        'ruteSimpan' => 'guru.rapor.catatan.store',
                        'baris' => $catatanBaris,
                        'rombel' => $rombel,
                    ])
                </div>
                <div class="overflow-x-auto rounded-xl border border-surface-variant/60">
                    <table class="w-full text-sm border-collapse">
                        <thead class="bg-surface-container-low">
                            <tr>
                                <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-left border-b border-surface-variant">Siswa</th>
                                <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-center border-b border-surface-variant">Status</th>
                                <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-left border-b border-surface-variant">Kekurangan</th>
                                <th class="px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant text-right border-b border-surface-variant">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($siap['siswa'] as $row)
                                <tr class="hover:bg-surface-container-low/60">
                                    <td class="px-4 py-3 border-b border-surface-container">
                                        <p class="font-semibold text-on-surface">{{ $row['siswa']->nama }}</p>
                                        <p class="text-[11px] text-on-surface-variant">NIS {{ $row['siswa']->nis }}</p>
                                    </td>
                                    <td class="px-4 py-3 border-b border-surface-container text-center">
                                        @if ($row['siap'])
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[12px] font-bold bg-primary-fixed text-on-primary-fixed-variant">Siap</span>
                                        @else
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[12px] font-bold bg-error-container text-on-error-container">Kurang</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border-b border-surface-container text-[13px]">
                                        @if ($row['kurang'] === [])
                                            <span class="text-on-surface-variant">—</span>
                                        @else
                                            <ul class="space-y-1">
                                                @foreach ($row['kurang'] as $item)
                                                    <li>
                                                        <span class="text-on-surface">{{ $item['pesan'] }}</span>
                                                        <a href="{{ route($item['rute'], $item['param']) }}{{ isset($item['fragmen']) ? '#'.$item['fragmen'] : '' }}" class="text-primary font-semibold hover:underline">Isi langsung ›</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border-b border-surface-container text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route($konteks.'.rapor.show', [$rombel, $row['siswa']]) }}" class="inline-flex items-center justify-center px-3 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors text-[13px] font-semibold" title="Pratinjau">Rapor</a>
                                            <a href="{{ route($konteks.'.rapor.show-p5', [$rombel, $row['siswa']]) }}" class="inline-flex items-center justify-center px-3 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors text-[13px] font-semibold" title="Rapor P5">P5</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
