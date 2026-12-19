<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\DeliveryMethod;
use App\Enums\OrderMode;
use App\Enums\OrderStatus;
use App\Models\CabinetBundle;
use App\Models\Order;
use App\Models\PromoCode;
use App\Models\StoreSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private readonly PricingService $pricingService,
    ) {
    }

    /**
     * Normalisasi nomor WhatsApp Indonesia: 0812... / +62812... / 812... => 62812...
     */
    public function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        return $digits;
    }

    /**
     * Simpan pesanan nyata (orders + order_items) dengan harga yang selalu dihitung ulang di server.
     *
     * @param  array<string, mixed>  $validated
     */
    public function createOrder(array $validated, ?int $buyerId = null): Order
    {
        $mode = (string) $validated['mode'];
        $deliveryMethod = (string) ($validated['delivery_method'] ?? ($mode === 'cabinet' ? 'pickup' : 'delivery'));
        $city = $validated['city'] ?? null;

        $pricingPayload = $mode === 'atelier'
            ? [
                'garment_style_slug' => $validated['garment_style_slug'] ?? '',
                'fabric_slug' => $validated['fabric_slug'] ?? '',
                'base_color_slug' => $validated['base_color_slug'] ?? '',
                'panel_placement_slug' => $validated['panel_placement_slug'] ?? '',
                'order_package_slug' => $validated['order_package_slug'] ?? '',
                'packaging_addon_slugs' => array_values((array) ($validated['packaging_addon_slugs'] ?? [])),
                'delivery_method' => $deliveryMethod,
                'city' => $city,
                'promo_code' => $validated['promo_code'] ?? null,
            ]
            : [
                'cabinet_bundle_slug' => $validated['cabinet_bundle_slug'] ?? null,
                'fabric_slugs' => array_values((array) ($validated['fabric_slugs'] ?? [])),
                'delivery_method' => $deliveryMethod,
                'city' => $city,
                'promo_code' => $validated['promo_code'] ?? null,
            ];

        return DB::transaction(function () use ($validated, $mode, $deliveryMethod, $city, $pricingPayload, $buyerId) {
            $quote = $mode === 'atelier'
                ? $this->pricingService->quoteAtelier($pricingPayload)
                : $this->pricingService->quoteCabinet($pricingPayload);

            if ($mode === 'cabinet' && ! $quote['is_complete']) {
                throw ValidationException::withMessages([
                    'fabric_slugs' => 'Paket hampers membutuhkan tepat 6 gulungan kain. Saat ini baru '.count($pricingPayload['fabric_slugs']).' gulungan.',
                ]);
            }

            $summary = $quote['summary'];

            // Kunci baris promo & naikkan kuota pemakaian secara aman.
            $promoId = null;
            $promoCodeSnapshot = null;

            if (($quote['promo']['applied'] ?? false) && ! empty($quote['promo']['code'])) {
                $promo = PromoCode::query()->where('code', $quote['promo']['code'])->lockForUpdate()->first();

                if (! $promo) {
                    throw ValidationException::withMessages(['promo_code' => 'Kode promo tidak ditemukan.']);
                }

                if ($promo->usage_limit !== null && $promo->used_count >= $promo->usage_limit) {
                    throw ValidationException::withMessages(['promo_code' => 'Kuota kode promo sudah habis.']);
                }

                $promo->increment('used_count');
                $promoId = $promo->id;
                $promoCodeSnapshot = $promo->code;
            }

            $orderCode = $this->generateOrderCode();
            $customerName = trim((string) $validated['customer_name']);
            $customerPhone = $this->normalizePhone((string) $validated['customer_phone']);

            $cabinetBundleId = null;

            if ($mode === 'cabinet' && ! empty($quote['bundle']['slug'])) {
                $cabinetBundleId = CabinetBundle::query()->where('slug', $quote['bundle']['slug'])->value('id');
            }

            $order = Order::query()->create([
                'buyer_id' => $buyerId,
                'order_code' => $orderCode,
                'mode' => $mode,
                'status' => OrderStatus::PENDING->value,
                'customer_name' => $customerName,
                'customer_phone' => $customerPhone,
                'delivery_method' => $deliveryMethod,
                'shipping_address' => $validated['shipping_address'] ?? null,
                'city' => $city,
                'notes' => $validated['notes'] ?? null,
                'subtotal' => (int) $summary['subtotal'],
                'discount_amount' => (int) $summary['promo_discount'],
                'packaging_fee' => (int) $summary['packaging_fee'],
                'shipping_estimate' => (int) $summary['shipping_estimate'],
                'grand_total' => (int) $summary['grand_total'],
                'total_meters' => (float) $summary['total_meters'],
                'promo_code_id' => $promoId,
                'promo_code_snapshot' => $promoCodeSnapshot,
                'cabinet_bundle_id' => $cabinetBundleId,
                'config_snapshot' => [
                    'mode' => $mode,
                    'input' => $pricingPayload,
                    'quote' => $quote,
                    'extras' => [
                        'package_discount' => (int) $summary['package_discount'],
                        'bundle_savings' => (int) $summary['bundle_savings'],
                    ],
                ],
            ]);

            foreach ($quote['receipt_lines'] as $line) {
                $meta = array_filter([
                    'fabric_slug' => $line['fabric_slug'] ?? null,
                    'addon_type' => $line['addon_type'] ?? null,
                    'formatted_line_total' => $line['formatted_line_total'] ?? null,
                    'formatted_unit_price' => $line['formatted_unit_price'] ?? null,
                ], fn ($value) => $value !== null);

                $order->items()->create([
                    'slot_index' => $line['slot_index'] ?? null,
                    'item_role' => $line['item_role'],
                    'label' => mb_substr((string) $line['label'], 0, 140),
                    'detail_text' => isset($line['detail_text']) ? mb_substr((string) $line['detail_text'], 0, 255) : null,
                    'fabric_id' => $line['fabric_id'] ?? null,
                    'quantity' => (int) ($line['qty'] ?? 1),
                    'unit_price' => (int) ($line['unit_price'] ?? 0),
                    'line_total' => (int) ($line['line_total'] ?? 0),
                    'meta' => $meta ?: null,
                ]);
            }

            $order->whatsapp_url = $this->buildWhatsappUrl($order, $quote, $customerName, $deliveryMethod, $city);
            $order->save();

            return $order->load('items');
        });
    }

    private function generateOrderCode(): string
    {
        $prefix = 'RKP-'.now('Asia/Jakarta')->format('Ym').'-';
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $suffix = '';
            for ($i = 0; $i < 4; $i++) {
                $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $code = $prefix.$suffix;
        } while (Order::query()->where('order_code', $code)->exists());

        return $code;
    }

    /**
     * @param  array<string, mixed>  $quote
     */
    private function buildWhatsappUrl(Order $order, array $quote, string $customerName, string $deliveryMethod, ?string $city): string
    {
        $rawNumber = (string) StoreSetting::getValue('whatsapp_number', config('rumahkain.whatsapp_number'));
        $waNumber = preg_replace('/\D+/', '', $rawNumber) ?: '6281200000000';

        $modeLabel = $order->mode === OrderMode::ATELIER
            ? 'Meja Rancang Busana'
            : 'Hampers 6 Gulungan';

        $methodLabel = $deliveryMethod === DeliveryMethod::PICKUP->value
            ? 'Ambil di Butik'
            : 'Kirim Ekspedisi'.($city ? " ({$city})" : '');

        $lines = [];

        foreach ($quote['receipt_lines'] as $line) {
            $qty = (int) ($line['qty'] ?? 1);
            $price = (int) ($line['line_total'] ?? 0);
            $priceText = $price > 0 ? ' — '.format_idr($price) : '';
            $qtyText = $qty > 1 ? $qty.'× ' : '';
            $lines[] = '- '.$qtyText.$line['label'].$priceText;
        }

        if (($quote['summary']['package_discount'] ?? 0) > 0) {
            $lines[] = '- Diskon paket — -'.format_idr((int) $quote['summary']['package_discount']);
        }

        if (($quote['promo']['discount_amount'] ?? 0) > 0) {
            $lines[] = '- Promo '.$quote['promo']['code'].' — -'.format_idr((int) $quote['promo']['discount_amount']);
        }

        $message = implode("\n", [
            'Halo Rumah Kain Palembang, saya ingin konfirmasi pesanan:',
            'Kode: '.$order->order_code,
            'Mode: '.$modeLabel,
            'Nama: '.$customerName,
            'Metode: '.$methodLabel,
            'Ringkasan:',
            implode("\n", $lines),
            'Total Estimasi: '.format_idr((int) $quote['summary']['grand_total']),
            'Nota Digital: '.url('/nota/'.$order->order_code),
        ]);

        return 'https://wa.me/'.$waNumber.'?text='.rawurlencode($message);
    }
}
