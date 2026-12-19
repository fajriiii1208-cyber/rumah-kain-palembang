<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreOrderRequest;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $buyerId = Auth::guard('buyer')->id();
        $order = $this->orderService->createOrder($request->validated(), $buyerId ? (int) $buyerId : null);

        return response()->json([
            'order_code' => $order->order_code,
            'mode' => $order->mode->value,
            'status' => $order->status->value,
            'status_label' => $order->status->label(),
            'subtotal' => $order->subtotal,
            'discount_amount' => $order->discount_amount,
            'packaging_fee' => $order->packaging_fee,
            'shipping_estimate' => $order->shipping_estimate,
            'grand_total' => $order->grand_total,
            'grand_total_formatted' => format_idr($order->grand_total),
            'total_meters' => (float) $order->total_meters,
            'receipt_url' => url('/nota/'.$order->order_code),
            'whatsapp_url' => $order->whatsapp_url,
        ], 201);
    }
}
