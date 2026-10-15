@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-[13px] text-on-surface']) }}>
    {{ $value ?? $slot }}
</label>
