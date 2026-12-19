<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AtelierQuoteRequest;
use App\Http\Requests\Api\CabinetQuoteRequest;
use App\Services\PricingService;
use Illuminate\Http\JsonResponse;

class QuoteController extends Controller
{
    public function __construct(private readonly PricingService $pricingService)
    {
    }

    public function atelier(AtelierQuoteRequest $request): JsonResponse
    {
        return response()->json(
            $this->pricingService->quoteAtelier($request->validated())
        );
    }

    public function cabinet(CabinetQuoteRequest $request): JsonResponse
    {
        return response()->json(
            $this->pricingService->quoteCabinet($request->validated())
        );
    }
}
