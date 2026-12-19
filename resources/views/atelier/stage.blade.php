{{-- Panggung Mode 1: Meja Rancang Busana (roda · baki 6 kompartemen · nota live) --}}
<section class="atelier-stage-grid" aria-label="Meja Rancang Busana">
    <div class="atelier-wheel-col">
        @include('atelier.wheel')
    </div>

    <div class="atelier-center min-w-0">
        @include('atelier.tray')
    </div>

    <div class="atelier-receipt-desktop">
        @include('atelier.receipt', ['barcodeId' => 'atelier-barcode-target'])
    </div>
</section>
