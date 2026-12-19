@props(['text' => ''])

@php
    $ribbonText = trim((string) $text) !== ''
        ? trim((string) $text)
        : 'Disc akhir tahun · Gunakan kode AKHIRTAHUN untuk potongan 10%';
    $highlighted = preg_replace(
        '/\b(AKHIRTAHUN|SARIMBIT50|HAMPERS75)\b/',
        '<strong>$1</strong>',
        e($ribbonText),
    );
@endphp

<div
    class="rk-promo-ribbon"
    x-data="{ show: (() => { try { return localStorage.getItem('rk_promo_dismissed') !== '1'; } catch (e) { return true; } })() }"
    x-show="show"
    x-cloak
    role="region"
    aria-label="Pengumuman promo"
>
    <x-icon name="sparkles" size="13" class="inline-block align-[-2px] mr-1" />
    <span>{!! $highlighted !!}</span>
    <button
        type="button"
        class="rk-promo-ribbon-close"
        @click="show = false; try { localStorage.setItem('rk_promo_dismissed', '1'); } catch (e) {}"
        aria-label="Tutup pengumuman promo"
        title="Tutup"
    >
        <x-icon name="x" size="13" />
    </button>
</div>
