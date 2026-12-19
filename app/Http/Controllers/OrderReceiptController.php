<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;

class OrderReceiptController extends Controller
{
    public function show(string $orderCode)
    {
        $order = Order::query()
            ->with(['items.fabric', 'promoCode', 'cabinetBundle'])
            ->where('order_code', strtoupper($orderCode))
            ->firstOrFail();

        $snapshot = $order->config_snapshot ?? [];
        $quote = $snapshot['quote'] ?? [];
        $settings = [
            'store_name' => config('rumahkain.store_name'),
            'instagram_handle' => config('rumahkain.instagram_handle'),
            'whatsapp_number' => config('rumahkain.whatsapp_number'),
            'pickup_address' => \App\Models\StoreSetting::getValue('pickup_address', 'Butik Rumah Kain Palembang'),
            'pickup_hours' => \App\Models\StoreSetting::getValue('pickup_hours', 'Senin–Sabtu, 09.00–20.00 WIB'),
        ];

        return view('checkout.receipt-page', [
            'order' => $order,
            'snapshot' => $snapshot,
            'quote' => $quote,
            'settings' => $settings,
        ]);
    }
}
