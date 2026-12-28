@props(['name'])
@php
    $jenis = match ($name) {
        'fact_check', 'check_circle', 'assignment_turned_in', 'how_to_reg' => 'check',
        'star', 'analytics', 'bar_chart', 'monitoring', 'space_dashboard', 'school' => 'chart',
        'calendar_month', 'date_range', 'event', 'today' => 'calendar',
        'description', 'workspace_premium', 'auto_stories', 'book', 'menu_book' => 'report',
        'person', 'group', 'groups', 'family_restroom', 'meeting_room', 'diversity_3' => 'people',
        default => null,
    };
@endphp
@if ($jenis)
    <svg {{ $attributes->class(['ui-motion-icon']) }} viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
        @if ($jenis === 'check')
            <circle cx="14" cy="14" r="10" opacity=".28" class="ui-icon-ring" />
            <circle cx="14" cy="14" r="7.7" fill="currentColor" fill-opacity=".08" />
            <path d="m9.5 14 3 3 6-6" stroke-width="2.4" class="ui-icon-check" />
        @elseif ($jenis === 'chart')
            <path d="M4 24h21" opacity=".4" />
            <rect x="6" y="14" width="3.5" height="8" rx="1.4" fill="currentColor" stroke="none" opacity=".5" class="ui-icon-bar ui-icon-bar-1" />
            <rect x="12" y="8" width="3.5" height="14" rx="1.4" fill="currentColor" stroke="none" class="ui-icon-bar ui-icon-bar-2" />
            <rect x="18" y="11" width="3.5" height="11" rx="1.4" fill="currentColor" stroke="none" opacity=".7" class="ui-icon-bar ui-icon-bar-3" />
            <path d="M21 3v4m-2-2h4" class="ui-icon-spark" />
        @elseif ($jenis === 'calendar')
            <rect x="5" y="6" width="18" height="18" rx="4" fill="currentColor" fill-opacity=".07" />
            <path d="M5 12h18M10 4v5m8-5v5" />
            <g class="ui-icon-page"><path d="M9 16h3m4 0h3M9 20h3" opacity=".5" /><path d="m16 20 1.5 1.5 3-3" stroke-width="2" /></g>
        @elseif ($jenis === 'report')
            <g class="ui-icon-page"><rect x="6" y="4" width="16" height="20" rx="3.5" fill="currentColor" fill-opacity=".08" /><path d="M10 9h8m-8 4h8m-8 4h4" opacity=".7" /><circle cx="18" cy="20" r="2.2" fill="currentColor" fill-opacity=".3" class="ui-icon-spark" /></g>
        @elseif ($jenis === 'people')
            <g class="ui-icon-page"><circle cx="14" cy="9" r="3.5" fill="currentColor" fill-opacity=".08" /><path d="M7 23v-2a7 7 0 0 1 14 0v2z" fill="currentColor" fill-opacity=".12" /></g>
            <path d="M5 10a3 3 0 0 0 0 6m18-6a3 3 0 0 1 0 6M3 22v-2a4 4 0 0 1 3-3m19 5v-2a4 4 0 0 0-3-3" opacity=".4" class="ui-icon-spark" />
        @endif
    </svg>
@else
    <span {{ $attributes->class(['material-symbols-outlined']) }} aria-hidden="true">{{ $name }}</span>
@endif
