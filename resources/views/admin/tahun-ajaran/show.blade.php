<x-app-layout>
    <div class="w-full max-w-3xl space-y-4">
        <div class="ui-card bg-surface-container-lowest rounded-xl shadow p-6 sm:p-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[20px] font-bold text-on-surface">{{ $tahun->nama }} &middot; {{ ucfirst($tahun->semester) }}</p>
                    <p class="text-[13px] text-on-surface-variant">
                        {{ $tahun->tanggal_mulai?->locale('id')->isoFormat('D MMM YYYY') ?? '-' }} – {{ $tahun->tanggal_selesai?->locale('id')->isoFormat('D MMM YYYY') ?? '-' }}
                    </p>
                </div>
                @if ($tahun->aktif)
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                @else
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-surface-container-high text-on-surface-variant">Nonaktif</span>
                @endif
            </div>

            <div class="mt-4 grid grid-cols-2 gap-3 text-center">
                <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                    <p class="text-[11px] text-on-surface-variant">Rombel</p>
                    <p class="text-[20px] font-bold text-on-surface">{{ $tahun->rombel_count }}</p>
                </div>
                <div class="ui-soft-card rounded-xl bg-surface-container-low p-4">
                    <p class="text-[11px] text-on-surface-variant">Periode PPDB</p>
                    <p class="text-[20px] font-bold text-on-surface">{{ $tahun->ppdb_periode_count }}</p>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-3">
                <a href="{{ route('admin.tahun-ajaran.edit', $tahun) }}" class="px-5 py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold">Ubah</a>
                @if (! $tahun->aktif)
                    <form method="post" action="{{ route('admin.tahun-ajaran.aktifkan', $tahun) }}" data-konfirmasi="Periode aktif lain akan dinonaktifkan." data-judul="Aktifkan periode?" data-ya="Ya, Aktifkan" data-varian="hijau">
                        @csrf
                        @method('patch')
                        <button type="submit" class="px-5 py-2.5 rounded-full border border-outline-variant text-on-surface text-sm font-semibold">Aktifkan</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
