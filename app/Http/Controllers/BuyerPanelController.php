<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CatalogService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuyerPanelController extends Controller
{
    public function __construct(
        private readonly CatalogService $catalogService,
        private readonly OrderService $orderService,
    ) {
    }

    public function index(): View
    {
        return view('buyer.dashboard', $this->baseData());
    }

    /**
     * Lacak pesanan pembeli memakai kode pesanan + nomor WhatsApp pemesan.
     */
    public function track(Request $request): View
    {
        $validated = $request->validate([
            'order_code' => ['required', 'string', 'max:40'],
            'customer_phone' => ['required', 'string', 'max:25'],
        ], [
            'order_code.required' => 'Kode pesanan wajib diisi.',
            'order_code.max' => 'Kode pesanan terlalu panjang.',
            'customer_phone.required' => 'Nomor WhatsApp pemesan wajib diisi.',
            'customer_phone.max' => 'Nomor WhatsApp terlalu panjang.',
        ]);

        $code = strtoupper(preg_replace('/\s+/', '', (string) $validated['order_code']) ?? '');
        $phone = $this->orderService->normalizePhone((string) $validated['customer_phone']);

        $order = $code === ''
            ? null
            : Order::query()->with('items')->where('order_code', $code)->first();

        $lookupError = null;

        // Jangan bocorkan apakah kode ada atau nomornya salah: satu pesan yang sama.
        if (! $order || ! hash_equals((string) $order->customer_phone, $phone)) {
            $order = null;
            $lookupError = 'Pesanan tidak ditemukan. Periksa kembali kode pesanan dan nomor WhatsApp yang dipakai saat memesan.';
        }

        return view('buyer.dashboard', array_merge($this->baseData(), [
            'lookupOrder' => $order,
            'lookupError' => $lookupError,
            'lookupCode' => $code,
        ]));
    }

    /**
     * @return array<string, mixed>
     */
    private function baseData(): array
    {
        return [
            'catalog' => $this->catalogService->getPublicPayload(),
        ];
    }
}
