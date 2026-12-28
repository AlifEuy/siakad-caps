@if ($anak?->rombel)
    <p class="mb-3 text-[13px] text-on-surface-variant">Kelas {{ $anak->rombel->nama }} &middot; {{ $anak->rombel->tahunAjaran->label_efektif }}</p>
@endif
<div class="flex flex-wrap items-center gap-2">
    @foreach ($semua as $pilihan)
        <a href="{{ request()->fullUrlWithQuery(['anak_id' => $pilihan->id]) }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $anak && $anak->id === $pilihan->id ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant' }}">{{ $pilihan->nama }}</a>
    @endforeach
</div>
<div class="mt-4 flex flex-wrap items-center gap-2 text-sm font-semibold">
    <a href="{{ route('orang-tua.beranda', ['anak_id' => $anak?->id]) }}" class="px-4 py-2 rounded-full {{ request()->routeIs('orang-tua.beranda') ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant' }}">Beranda</a>
    <a href="{{ route('orang-tua.nilai.index', ['anak_id' => $anak?->id]) }}" class="px-4 py-2 rounded-full {{ request()->routeIs('orang-tua.nilai.*') ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant' }}">Nilai</a>
    <a href="{{ route('orang-tua.kehadiran.index', ['anak_id' => $anak?->id]) }}" class="px-4 py-2 rounded-full {{ request()->routeIs('orang-tua.kehadiran.*') ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant' }}">Kehadiran</a>
    <a href="{{ route('orang-tua.buku-rapor.index', ['anak_id' => $anak?->id]) }}" class="px-4 py-2 rounded-full {{ request()->routeIs('orang-tua.buku-rapor.*') ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant' }}">Buku Rapor</a>
</div>
