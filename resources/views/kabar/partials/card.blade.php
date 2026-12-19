@php
    $href = rk_link($card->link_url);
    $tone = array_key_exists($card->badge_tone, \App\Models\FlyerCard::TONES) ? $card->badge_tone : 'red';
    $external = rk_link_is_external($href);
    $placeholderLabel = $large ? 'Foto segera hadir' : 'Segera hadir';
@endphp

<article class="kb-card {{ $large ? 'kb-card--large' : 'kb-card--small' }}">
    @if (filled($card->badge_text))
        <span class="kb-badge kb-badge--{{ $tone }}">{{ $card->badge_text }}</span>
    @endif

    @if ($href)
        <a href="{{ $href }}" class="kb-card__anchor" @if ($external) target="_blank" rel="noopener" @endif>
    @else
        <div class="kb-card__anchor">
    @endif

        <div class="kb-card__media kb-tone-{{ $tone }}">
            @if ($card->image_url)
                <img src="{{ $card->image_url }}" alt="{{ $card->title }}" loading="lazy" class="kb-card__img">
            @else
                <x-kabar.placeholder :tone="$tone" :label="$placeholderLabel" :variant="$large ? 'feature' : 'small'" />
            @endif
        </div>

        <div class="kb-card__body">
            <h3 class="kb-card__title">{{ $card->title }}</h3>
            @if (filled($card->subtitle))
                <p class="kb-card__subtitle">{{ $card->subtitle }}</p>
            @endif
        </div>

    @if ($href)
        </a>
    @else
        </div>
    @endif
</article>
