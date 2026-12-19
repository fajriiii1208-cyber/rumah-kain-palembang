@php
    $href = rk_link($item->link_url);
    $external = rk_link_is_external($href);
    $tone = $item->badge_tone && array_key_exists($item->badge_tone, \App\Models\FlyerCard::TONES) ? $item->badge_tone : 'red';
    $hasPrice = $item->price !== null;
    $hasCompare = $hasPrice && $item->compare_price !== null && $item->compare_price > $item->price;
@endphp

<article class="kb-product" data-kb-item data-filter="{{ $item->filter_label }}">
    <div class="kb-product__media kb-tone-{{ $tone }}">
        @if ($item->image_url)
            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy" class="kb-product__img">
        @else
            <x-kabar.placeholder tone="neutral" label="Foto segera hadir" variant="product" />
        @endif

        @if (filled($item->badge_text))
            <span class="kb-badge kb-badge--{{ $tone }} kb-product__badge">{{ $item->badge_text }}</span>
        @endif
    </div>

    <div class="kb-product__body">
        @if (filled($item->meta))
            <p class="kb-product__meta">{{ $item->meta }}</p>
        @endif

        <h3 class="kb-product__name">
            @if ($href)
                <a href="{{ $href }}" class="kb-product__name-link" @if ($external) target="_blank" rel="noopener" @endif>{{ $item->name }}</a>
            @else
                {{ $item->name }}
            @endif
        </h3>

        @if ($hasPrice)
            <p class="kb-product__price">
                @if ($hasCompare)
                    <span class="kb-product__compare">{{ format_idr($item->compare_price) }}</span>
                @endif
                <span class="kb-product__now">{{ format_idr($item->price) }}</span>
            </p>
        @endif

        @if (filled($item->price_note))
            <p class="kb-product__note">{{ $item->price_note }}</p>
        @endif

        @if ($href)
            <a href="{{ $href }}" class="kb-product__cta" @if ($external) target="_blank" rel="noopener" @endif>
                Lihat Detail
                <x-icon name="arrow-right" size="12" />
            </a>
        @endif
    </div>
</article>
