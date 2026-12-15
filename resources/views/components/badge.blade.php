@props([
    'variant' => 'blue',
])

<span {{ $attributes->merge(['class' => 'wbs-badge wbs-badge--' . $variant]) }}>
    {{ $slot }}
</span>
