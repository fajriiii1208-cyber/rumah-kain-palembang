@props([
    'variant' => 'gold',
    'size' => 'md',
    'block' => false,
    'type' => 'button',
])

@php
    $variantClass = match ($variant) {
        'ghost' => 'brass-btn--ghost',
        'outline' => 'brass-btn--outline',
        default => 'brass-btn--gold',
    };
    $sizeClass = match ($size) {
        'sm' => 'brass-btn--sm',
        'lg' => 'brass-btn--lg',
        default => 'brass-btn--md',
    };
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->class(array_filter(['brass-btn', 'rk-btn-press', $variantClass, $sizeClass, $block ? 'brass-btn--block' : null])) }}
>
    {{ $slot }}
</button>
