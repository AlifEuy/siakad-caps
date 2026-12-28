@props(['label', 'ikon', 'nilai', 'sub' => null])

<div class="ui-card ui-stat-card ui-exploded">
    <div class="ui-stat-heading flex items-center justify-between">
        <span class="ui-stat-label">{{ $label }}</span>
        <span class="ui-stat-icon"><x-motion-icon :name="$ikon" class="text-[22px]" /></span>
    </div>
    <p @class(['ui-stat-value', 'ui-stat-value-text' => !is_numeric($nilai)])>{{ $nilai }}</p>
    @if ($sub)
        <p class="ui-stat-note text-[12px] text-on-surface-variant">{{ $sub }}</p>
    @endif
</div>
