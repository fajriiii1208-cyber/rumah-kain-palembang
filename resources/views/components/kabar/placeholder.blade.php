@props(['tone' => 'neutral', 'label' => 'Foto segera hadir', 'variant' => 'product'])

@php
    $toneClass = in_array($tone, ['red', 'black', 'green', 'blue', 'gold', 'neutral'], true) ? $tone : 'neutral';
    $variantClass = in_array($variant, ['feature', 'small', 'product'], true) ? $variant : 'product';
@endphp

<div {{ $attributes->class(['kb-ph', 'kb-ph--'.$variantClass, 'kb-tone-'.$toneClass]) }} aria-hidden="true">
    <span class="kb-ph__mark"><x-brand-logo :size="$variant === 'product' ? 'sm' : 'md'" /></span>
    @if (filled($label))
        <span class="kb-ph__label">{{ $label }}</span>
    @endif
</div>
