@props(['title', 'description' => null, 'eyebrow' => 'Ruang akademik', 'icon' => 'auto_awesome'])

<section {{ $attributes->class(['ui-page-hero']) }}>
    <div class="ui-hero-copy min-w-0 flex-1">
        <div class="ui-hero-kicker"><x-motion-icon :name="$icon" class="text-[15px]" />{{ $eyebrow }}</div>
        <h1 data-ui-flap>{{ $title }}</h1>
        @if ($description)<p>{{ $description }}</p>@endif
        @if ($slot->isNotEmpty())<div class="ui-hero-actions">{{ $slot }}</div>@endif
    </div>
    <x-academic-scene />
</section>
