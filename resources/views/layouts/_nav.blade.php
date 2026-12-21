@if ($beranda)
<a href="{{ $beranda['href'] }}" @if ($beranda['aktif']) aria-current="page" @endif title="{{ $beranda['label'] }}" class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-all {{ $beranda['aktif'] ? 'bg-primary text-on-primary font-medium shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
    <span class="material-symbols-outlined text-[20px] shrink-0">{{ $beranda['ikon'] }}</span>
    <span class="text-label-md nav-teks">{{ $beranda['label'] }}</span>
</a>
@endif
@foreach ($grupTautan as $grup)
    <p class="nav-teks px-space-md pt-space-md pb-space-xs text-[11px] font-semibold uppercase tracking-wider text-outline">{{ $grup['judul'] }}</p>
    @foreach ($grup['items'] as $item)
        <a href="{{ $item['href'] }}" @if ($item['aktif']) aria-current="page" @endif title="{{ $item['label'] }}" class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-all {{ $item['aktif'] ? 'bg-primary text-on-primary font-medium shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">{{ $item['ikon'] }}</span>
            <span class="text-label-md nav-teks">{{ $item['label'] }}</span>
        </a>
    @endforeach
@endforeach
@foreach ($tautanDatar as $item)
    <a href="{{ $item['href'] }}" @if ($item['aktif']) aria-current="page" @endif title="{{ $item['label'] }}" class="flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-all {{ $item['aktif'] ? 'bg-primary text-on-primary font-medium shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[20px] shrink-0">{{ $item['ikon'] }}</span>
        <span class="text-label-md nav-teks">{{ $item['label'] }}</span>
    </a>
@endforeach
