@if ($beranda)
<a href="{{ $beranda['href'] }}" @if ($beranda['aktif']) aria-current="page" @endif title="{{ $beranda['label'] }}" aria-label="{{ $beranda['label'] }}" data-menu-label="{{ $beranda['label'] }}" class="ui-nav-link flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-all {{ $beranda['aktif'] ? 'bg-primary text-on-primary font-medium shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
    <span class="material-symbols-outlined text-[20px] shrink-0">{{ $beranda['ikon'] }}</span>
    <span class="text-label-md nav-teks">{{ $beranda['label'] }}</span>
</a>
@endif
@foreach ($grupTautan as $grup)
    <p class="ui-nav-group nav-teks px-space-md pt-space-md pb-space-xs text-[11px] font-semibold uppercase tracking-wider text-outline">{{ $grup['judul'] }}</p>
    @foreach ($grup['items'] as $item)
        <a href="{{ $item['href'] }}" @if ($item['aktif']) aria-current="page" @endif title="{{ $item['label'] }}" aria-label="{{ $item['label'] }}" data-menu-label="{{ $item['label'] }}" data-menu-icon="{{ $item['ikon'] }}" class="ui-nav-link flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-all {{ $item['aktif'] ? 'bg-primary text-on-primary font-medium shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
            @if (in_array($item['ikon'], ['fact_check', 'star', 'workspace_premium', 'monitoring']))<x-motion-icon :name="$item['ikon']" class="text-[20px] shrink-0" />@else<span class="material-symbols-outlined text-[20px] shrink-0">{{ $item['ikon'] }}</span>@endif
            <span class="text-label-md nav-teks">{{ $item['label'] }}</span>
        </a>
    @endforeach
@endforeach
@foreach ($tautanDatar as $item)
    <a href="{{ $item['href'] }}" @if ($item['aktif']) aria-current="page" @endif title="{{ $item['label'] }}" aria-label="{{ $item['label'] }}" data-menu-label="{{ $item['label'] }}" data-menu-icon="{{ $item['ikon'] }}" class="ui-nav-link flex items-center gap-space-md px-space-md py-space-sm rounded-lg transition-all {{ $item['aktif'] ? 'bg-primary text-on-primary font-medium shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
        @if (in_array($item['ikon'], ['fact_check', 'star', 'workspace_premium', 'monitoring']))<x-motion-icon :name="$item['ikon']" class="text-[20px] shrink-0" />@else<span class="material-symbols-outlined text-[20px] shrink-0">{{ $item['ikon'] }}</span>@endif
        <span class="text-label-md nav-teks">{{ $item['label'] }}</span>
    </a>
@endforeach
