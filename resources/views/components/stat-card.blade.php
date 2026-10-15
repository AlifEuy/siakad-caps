@props(['label', 'ikon', 'nilai', 'sub' => null])

<div class="bg-surface-container-lowest rounded-xl p-5 shadow">
    <div class="flex items-center justify-between">
        <span class="text-[12px] uppercase tracking-wider text-outline font-semibold">{{ $label }}</span>
        <span class="material-symbols-outlined text-primary text-[22px]">{{ $ikon }}</span>
    </div>
    <p class="mt-2 text-headline-lg text-on-surface">{{ $nilai }}</p>
    @if ($sub)
        <p class="mt-1 text-[12px] text-on-surface-variant">{{ $sub }}</p>
    @endif
</div>
