@extends('layouts.app')

@php
    $storeName = $store['store_name'] ?? config('rumahkain.store_name');
    $ctaHref = rk_link($header['flyer_cta_url'] ?? '');
    $ctaExternal = rk_link_is_external($ctaHref);
    $waUrl = rk_whatsapp_url($store['whatsapp_number'] ?? '');
    $instagram = trim((string) ($store['instagram_handle'] ?? ''));
    $instagramUrl = $instagram !== '' ? 'https://instagram.com/'.ltrim($instagram, '@') : null;
    $heroImage = $header['hero_image_url'] ?? null;
@endphp

@section('title', $storeName.' — Kabar & Brosur Mingguan')
@section('meta_description', 'Kabar mingguan '.$storeName.': '.($header['flyer_subtitle'] ?: 'pilihan wastra, busana, dan paket hadiah terbaru.'))

@section('content')
<div id="top" class="kb-page">
    {{-- Header halaman --}}
    <header class="kb-topbar">
        <div class="kb-shell kb-topbar__inner">
            <a href="{{ route('home') }}" class="kb-brand" aria-label="{{ $storeName }} — beranda">
                <x-brand-logo size="sm" />
                <span class="kb-brand__text">
                    <span class="kb-brand__name">{{ $storeName }}</span>
                    <span class="kb-brand__sub">Kabar &amp; Brosur</span>
                </span>
            </a>

            <nav class="kb-topnav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="kb-topnav__link">Etalase</a>
                <a href="{{ route('home', ['mode' => 'atelier']) }}" class="kb-topnav__link kb-topnav__link--optional">Meja Rancang</a>
                <a href="{{ route('home', ['mode' => 'cabinet']) }}" class="kb-topnav__link kb-topnav__link--optional">Lemari Hampers</a>
                <a href="{{ route('kabar.show') }}" class="kb-topnav__link is-active" aria-current="page">Kabar</a>
                <a href="{{ route('buyer.dashboard') }}" class="kb-topnav__icon" aria-label="Panel Pembeli" title="Panel Pembeli">
                    <x-icon name="user" size="16" />
                </a>
            </nav>
        </div>
    </header>

    {{-- Hero edisi --}}
    <section class="kb-hero {{ $heroImage ? 'kb-hero--image' : '' }}" @if ($heroImage) style="--kb-hero-img: url('{{ $heroImage }}')" @endif>
        <div class="kb-shell kb-hero__inner">
            <div class="kb-hero__copy">
                @if (filled($header['flyer_kicker']))
                    <p class="kb-hero__kicker">{{ $header['flyer_kicker'] }}</p>
                @endif
                <h1 class="kb-hero__title">{{ $header['flyer_title'] }}</h1>
                @if (filled($header['flyer_subtitle']))
                    <p class="kb-hero__subtitle">{{ $header['flyer_subtitle'] }}</p>
                @endif
                @if (filled($header['flyer_cta_text']) && $ctaHref)
                    <a href="{{ $ctaHref }}" class="kb-hero__cta" @if ($ctaExternal) target="_blank" rel="noopener" @endif>
                        {{ $header['flyer_cta_text'] }}
                        <x-icon name="arrow-right" size="15" />
                    </a>
                @endif
            </div>

            @if (filled($header['flyer_date_range']))
                <p class="kb-hero__date">
                    <x-icon name="sparkles" size="14" class="kb-hero__date-icon" />
                    {{ $header['flyer_date_range'] }}
                </p>
            @endif
        </div>
    </section>

    {{-- Kartu sorotan --}}
    @if ($largeCards->isNotEmpty() || $smallCards->isNotEmpty())
        <section id="sorotan" class="kb-featured" aria-label="Sorotan edisi">
            <div class="kb-shell">
                @if ($largeCards->isNotEmpty())
                    <div class="kb-featured__large">
                        @foreach ($largeCards as $card)
                            @include('kabar.partials.card', ['card' => $card, 'large' => true])
                        @endforeach
                    </div>
                @endif

                @if ($smallCards->isNotEmpty())
                    <div class="kb-featured__small">
                        @foreach ($smallCards as $card)
                            @include('kabar.partials.card', ['card' => $card, 'large' => false])
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- Info layanan --}}
    @if (filled($header['flyer_info_title']) || filled($header['flyer_info_text']))
        <section class="kb-infostrip" aria-label="Informasi layanan">
            <div class="kb-shell">
                <details class="kb-info">
                    <summary class="kb-info__summary">
                        <span class="kb-info__title">
                            <x-icon name="truck" size="16" />
                            {{ $header['flyer_info_title'] ?: 'Layanan & Pengiriman' }}
                        </span>
                        <span class="kb-info__chevron"><x-icon name="chevron-down" size="16" /></span>
                    </summary>
                    @if (filled($header['flyer_info_text']))
                        <div class="kb-info__body">{{ $header['flyer_info_text'] }}</div>
                    @endif
                </details>
            </div>
        </section>
    @endif

    {{-- Navigasi anchor sticky --}}
    @if ($sections->isNotEmpty())
        <nav class="kb-anchor" aria-label="Navigasi bagian kabar" data-kb-anchor>
            <div class="kb-shell kb-anchor__inner">
                <button type="button" class="kb-anchor__arrow" data-kb-anchor-prev aria-label="Geser daftar bagian ke kiri">
                    <x-icon name="chevron-left" size="16" />
                </button>
                <div class="kb-anchor__track" data-kb-anchor-track>
                    @foreach ($sections as $section)
                        <a
                            href="#{{ $section->dom_id }}"
                            class="kb-anchor__link {{ $loop->first ? 'is-active' : '' }}"
                            data-kb-anchor-link="{{ $section->dom_id }}"
                            @if ($loop->first) aria-current="true" @endif
                        >{{ $section->nav_label ?: $section->title }}</a>
                    @endforeach
                </div>
                <button type="button" class="kb-anchor__arrow" data-kb-anchor-next aria-label="Geser daftar bagian ke kanan">
                    <x-icon name="chevron-right" size="16" />
                </button>
            </div>
        </nav>
    @endif

    {{-- Bagian rak belanja --}}
    <main>
        @foreach ($sections as $section)
            @include('kabar.partials.section', ['section' => $section])
        @endforeach

        {{-- Kategori produk --}}
        <section class="kb-categories" aria-label="Kategori produk">
            <div class="kb-shell">
                <p class="kb-eyebrow">Kategori Produk</p>
                <h2 class="kb-categories__title">Jelajahi Koleksi</h2>

                <div class="kb-categories__grid">
                    @foreach ($sections as $section)
                        <a href="#{{ $section->dom_id }}" class="kb-cat-link">
                            <span class="kb-cat-link__title">{{ $section->title }}</span>
                            <span class="kb-cat-link__meta">{{ $section->items->count() }} item pilihan · lihat bagian</span>
                        </a>
                    @endforeach

                    <a href="{{ route('home', ['mode' => 'atelier']) }}" class="kb-cat-link kb-cat-link--accent">
                        <span class="kb-cat-link__title">Meja Rancang Busana</span>
                        <span class="kb-cat-link__meta">Rancang busana dari kain, warna, dan panel pilihan</span>
                    </a>
                    <a href="{{ route('home', ['mode' => 'cabinet']) }}" class="kb-cat-link kb-cat-link--accent">
                        <span class="kb-cat-link__title">Lemari Hampers</span>
                        <span class="kb-cat-link__meta">Susun enam gulungan wastra dalam kotak hadiah</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="kb-footer">
        <div class="kb-shell kb-footer__inner">
            <div>
                <div class="flex items-center gap-3">
                    <x-brand-logo size="md" />
                    <div>
                        <p class="kb-footer__name">{{ $storeName }}</p>
                        <p class="kb-footer__city">{{ $store['store_city'] ?? 'Palembang' }}</p>
                    </div>
                </div>
                <p class="kb-footer__note">
                    Kabar &amp; brosur mingguan berisi pilihan wastra, busana, dan paket hadiah terbaru dari butik kami.
                    Setiap edisi dapat diperbarui langsung oleh penjual melalui Panel Penjual.
                </p>
                <div class="kb-footer__contacts">
                    @if ($waUrl)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="kb-footer__pill">
                            <x-icon name="message" size="14" />
                            WhatsApp
                        </a>
                    @endif
                    @if ($instagramUrl)
                        <a href="{{ $instagramUrl }}" target="_blank" rel="noopener" class="kb-footer__pill">
                            Instagram {{ $instagram }}
                        </a>
                    @endif
                </div>
            </div>

            <div class="kb-footer__links">
                <p class="kb-footer__heading">Mulai dari sini</p>
                <a href="{{ route('home', ['mode' => 'atelier']) }}">Meja Rancang Busana</a>
                <a href="{{ route('home', ['mode' => 'cabinet']) }}">Lemari Hampers</a>
                <a href="{{ route('buyer.dashboard') }}">Panel Pembeli</a>
                <a href="{{ route('home') }}">Etalase Lengkap</a>
            </div>
        </div>
        <div class="kb-shell kb-footer__base">
            <p>&copy; {{ rk_now()->year }} {{ $storeName }}. Harga dan ketersediaan mengikuti pembaruan katalog.</p>
            <p>Kabar &amp; Brosur Mingguan</p>
        </div>
    </footer>

    <a href="#top" class="kb-top" data-kb-top aria-label="Kembali ke atas" title="Kembali ke atas">
        <x-icon name="chevron-up" size="18" />
    </a>
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var smooth = reduceMotion ? 'auto' : 'smooth';

    /* Navigasi anchor sticky: panah geser + penanda bagian aktif */
    var anchorNav = document.querySelector('[data-kb-anchor]');
    if (anchorNav) {
        var track = anchorNav.querySelector('[data-kb-anchor-track]');
        var prevAnchor = anchorNav.querySelector('[data-kb-anchor-prev]');
        var nextAnchor = anchorNav.querySelector('[data-kb-anchor-next]');
        var links = Array.prototype.slice.call(anchorNav.querySelectorAll('[data-kb-anchor-link]'));
        var targets = links.map(function (link) {
            return document.getElementById(link.getAttribute('data-kb-anchor-link'));
        }).filter(Boolean);

        var anchorStep = function () {
            return Math.max(180, Math.round((track ? track.clientWidth : 320) * 0.6));
        };

        if (prevAnchor && track) {
            prevAnchor.addEventListener('click', function () {
                track.scrollBy({ left: -anchorStep(), behavior: smooth });
            });
        }
        if (nextAnchor && track) {
            nextAnchor.addEventListener('click', function () {
                track.scrollBy({ left: anchorStep(), behavior: smooth });
            });
        }

        var ticking = false;
        var updateActive = function () {
            ticking = false;
            var offset = anchorNav.getBoundingClientRect().height + 28;
            var currentId = targets.length ? targets[0].id : null;

            targets.forEach(function (section) {
                if (section.getBoundingClientRect().top - offset <= 1) {
                    currentId = section.id;
                }
            });

            if (currentId && (window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 4)) {
                currentId = targets[targets.length - 1].id;
            }

            var activeLink = null;
            links.forEach(function (link) {
                var isActive = link.getAttribute('data-kb-anchor-link') === currentId;
                link.classList.toggle('is-active', isActive);
                if (isActive) {
                    link.setAttribute('aria-current', 'true');
                    activeLink = link;
                } else {
                    link.removeAttribute('aria-current');
                }
            });

            if (activeLink && track) {
                var desired = activeLink.offsetLeft - (track.clientWidth - activeLink.offsetWidth) / 2;
                if (Math.abs(track.scrollLeft - desired) > 48) {
                    track.scrollTo({ left: Math.max(0, desired), behavior: smooth });
                }
            }
        };

        var onScroll = function () {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(updateActive);
            }
        };

        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll);
        links.forEach(function (link) {
            link.addEventListener('click', function () {
                links.forEach(function (other) {
                    other.classList.remove('is-active');
                    other.removeAttribute('aria-current');
                });
                link.classList.add('is-active');
                link.setAttribute('aria-current', 'true');
            });
        });

        updateActive();
    }

    /* Rak produk: panah geser + tab filter */
    Array.prototype.forEach.call(document.querySelectorAll('[data-kb-section]'), function (section) {
        var rail = section.querySelector('[data-kb-rail]');
        if (!rail) {
            return;
        }

        var prev = section.querySelector('[data-kb-rail-prev]');
        var next = section.querySelector('[data-kb-rail-next]');
        var railStep = function () {
            return Math.max(220, Math.round(rail.clientWidth * 0.7));
        };

        if (prev) {
            prev.addEventListener('click', function () {
                rail.scrollBy({ left: -railStep(), behavior: smooth });
            });
        }
        if (next) {
            next.addEventListener('click', function () {
                rail.scrollBy({ left: railStep(), behavior: smooth });
            });
        }

        var syncArrows = function () {
            var max = rail.scrollWidth - rail.clientWidth - 4;
            if (prev) {
                prev.disabled = rail.scrollLeft <= 4;
            }
            if (next) {
                next.disabled = max <= 0 || rail.scrollLeft >= max;
            }
        };

        rail.addEventListener('scroll', syncArrows, { passive: true });
        window.addEventListener('resize', syncArrows);
        syncArrows();

        var tabs = section.querySelector('[data-kb-tabs]');
        if (tabs) {
            var buttons = Array.prototype.slice.call(tabs.querySelectorAll('[data-kb-filter]'));
            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    var value = button.getAttribute('data-kb-filter');
                    buttons.forEach(function (other) {
                        var active = other === button;
                        other.classList.toggle('is-active', active);
                        other.setAttribute('aria-selected', active ? 'true' : 'false');
                    });

                    Array.prototype.forEach.call(section.querySelectorAll('[data-kb-item]'), function (item) {
                        var match = value === 'all' || item.getAttribute('data-filter') === value;
                        item.hidden = !match;
                    });

                    rail.scrollTo({ left: 0, behavior: 'auto' });
                    syncArrows();
                });
            });
        }
    });

    /* Tombol kembali ke atas */
    var topButton = document.querySelector('[data-kb-top]');
    if (topButton) {
        var toggleTop = function () {
            topButton.classList.toggle('is-visible', window.scrollY > 480);
        };
        window.addEventListener('scroll', toggleTop, { passive: true });
        toggleTop();
    }
})();
</script>
@endpush
