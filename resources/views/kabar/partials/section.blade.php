@php
    $tone = array_key_exists($section->badge_tone, \App\Models\FlyerCard::TONES) ? $section->badge_tone : 'red';
    $items = $section->items;
    $filters = $items->pluck('filter_label')->filter(static fn ($value) => filled($value))->unique()->values();
    $ctaHref = rk_link($section->cta_url);
@endphp

<section id="{{ $section->dom_id }}" class="kb-section" data-kb-section>
    <div class="kb-shell">
        <header class="kb-section__head">
            <div class="kb-section__copy">
                @if (filled($section->badge_text))
                    <span class="kb-badge kb-badge--{{ $tone }}">{{ $section->badge_text }}</span>
                @endif
                <h2 class="kb-section__title">{{ $section->title }}</h2>
                @if (filled($section->subtitle))
                    <p class="kb-section__subtitle">{{ $section->subtitle }}</p>
                @endif
            </div>

            @if (($ctaHref && filled($section->cta_text)) || $items->isNotEmpty())
                <div class="kb-section__actions">
                    @if ($ctaHref && filled($section->cta_text))
                        <a href="{{ $ctaHref }}" class="kb-section__cta" @if (rk_link_is_external($ctaHref)) target="_blank" rel="noopener" @endif>
                            {{ $section->cta_text }}
                            <x-icon name="arrow-right" size="14" />
                        </a>
                    @endif

                    @if ($items->isNotEmpty())
                        <div class="kb-rail-arrows">
                            <button type="button" class="kb-rail-arrow" data-kb-rail-prev aria-label="Geser produk ke kiri">
                                <x-icon name="chevron-left" size="16" />
                            </button>
                            <button type="button" class="kb-rail-arrow" data-kb-rail-next aria-label="Geser produk ke kanan">
                                <x-icon name="chevron-right" size="16" />
                            </button>
                        </div>
                    @endif
                </div>
            @endif
        </header>

        @if ($items->isEmpty())
            <div class="kb-empty">
                <x-icon name="shopping-bag" size="20" />
                <p>Belum ada item di bagian ini. Penjual dapat menambahkan produk melalui Panel Penjual.</p>
            </div>
        @else
            @if ($filters->isNotEmpty())
                <div class="kb-tabs" role="tablist" aria-label="Filter {{ $section->title }}" data-kb-tabs>
                    <button type="button" role="tab" class="kb-tab is-active" aria-selected="true" data-kb-filter="all">Semua</button>
                    @foreach ($filters as $filter)
                        <button type="button" role="tab" class="kb-tab" aria-selected="false" data-kb-filter="{{ $filter }}">{{ $filter }}</button>
                    @endforeach
                </div>
            @endif

            <div class="kb-rail-wrap">
                <div class="kb-rail" data-kb-rail>
                    @foreach ($items as $item)
                        @include('kabar.partials.item', ['item' => $item])
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
