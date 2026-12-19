<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CatalogService;
use Illuminate\Http\JsonResponse;

class CatalogController extends Controller
{
    public function __construct(private readonly CatalogService $catalogService)
    {
    }

    public function index(): JsonResponse
    {
        return response()
            ->json($this->catalogService->getPublicPayload())
            ->header('Cache-Control', 'public, max-age=60');
    }
}
