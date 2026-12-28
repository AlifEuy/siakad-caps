<x-app-layout>
    <div class="w-full">
        <div class="ui-card bg-surface-container-lowest shadow sm:rounded-xl overflow-hidden">
            <div class="ui-card-heading flex flex-wrap items-center justify-between gap-3 px-6 pt-6 mb-6">
                <h2 class="text-[20px] font-bold text-on-surface">Jadwal Rombel</h2>
                <div class="flex items-center gap-3">
                    <form method="get" action="{{ route('admin.jadwal.index') }}">
                        <select name="rombel_id" onchange="this.form.submit()" class="border-outline-variant rounded-xl shadow-sm text-sm focus:border-primary focus:ring-primary">
                            @if (! $rombel)
                                <option value="" selected disabled>Belum ada rombel pada tahun aktif</option>
                            @endif
                            @foreach ($rombels as $row)
                                <option value="{{ $row->id }}" @selected($rombel && $rombel->id === $row->id)>{{ $row->nama }} &middot; {{ $row->tahunAjaran->label_efektif }}</option>
                            @endforeach
                        </select>
                    </form>
                    @if ($rombel)
                        <a href="{{ route('admin.jadwal.create', ['rombel_id' => $rombel->id]) }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-lg hover:bg-primary-container shadow-sm transition-colors"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Jadwal</a>
                    @endif
                </div>
            </div>

            @if (! $rombel)
                <p class="px-6 pb-6 text-sm text-on-surface-variant">Belum ada rombel pada tahun aktif.</p>
            @else
                <div class="px-6 pb-6 grid xl:grid-cols-2 gap-4">
                    @foreach ($hariAktif as $hari)
                        <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                            <p class="font-bold text-on-surface text-[15px] capitalize">{{ $hari }}</p>
                            <div class="mt-3 space-y-2">
                                @forelse (($entri[$hari] ?? collect()) as $sel)
                                    <div class="ui-card ui-schedule-item flex items-center gap-3 rounded-xl bg-surface-container-lowest p-3 shadow-sm">
                                        <span class="text-[12px] font-bold text-primary whitespace-nowrap">{{ substr($sel->jam_mulai, 0, 5) }}–{{ substr($sel->jam_selesai, 0, 5) }}</span>
                                        <div class="min-w-0 flex-1">
                                            <p class="font-semibold text-on-surface text-[14px]">{{ $sel->label() }}{{ $sel->jenis === 'mapel' ? ' — '.$sel->mapel->nama : '' }}</p>
                                            <p class="text-[12px] text-on-surface-variant">{{ $sel->pengajar?->name ?? '—' }}@if ($sel->pengajar && ! $sel->pengajar->is_active) <span class="ml-1 px-2 py-0.5 text-[11px] font-semibold rounded-full bg-surface-container-high text-on-surface-variant">Nonaktif</span>@endif</p>
                                        </div>
                                        <div class="ui-schedule-actions flex items-center gap-1 shrink-0">
                                            <a href="{{ route('admin.jadwal.edit', $sel) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-primary hover:bg-primary-fixed transition-colors" title="Ubah">
                                                <span class="material-symbols-outlined text-[20px]">edit</span>
                                            </a>
                                            <form method="post" action="{{ route('admin.jadwal.destroy', $sel) }}" class="inline" data-konfirmasi="Jadwal yang dihapus tidak bisa dikembalikan." data-judul="Hapus Jadwal?" data-ya="Ya, Hapus" data-varian="bahaya">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-error hover:bg-error-container transition-colors cursor-pointer" title="Hapus">
                                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-[13px] text-on-surface-variant py-4 text-center">Belum ada kegiatan.</p>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
