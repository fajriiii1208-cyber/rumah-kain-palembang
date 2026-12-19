<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PromoCheckRequest;
use App\Services\PromoService;
use Illuminate\Http\JsonResponse;

class PromoController extends Controller
{
    public function __construct(private readonly PromoService $promoService)
    {
    }

    public function check(PromoCheckRequest $request): JsonResponse
    {
        $result = $this->promoService->evaluate(
            $request->string('code')->toString(),
            $request->string('mode')->toString(),
            (int) $request->input('subtotal', 0),
        );

        return response()->json([
            'applied' => $result['applied'],
            'code' => $result['code'],
            'title' => $result['promo']?->title,
            'discount_amount' => $result['discount_amount'],
            'discount_amount_formatted' => format_idr($result['discount_amount']),
            'message' => $result['message'],
        ]);
    }
}
