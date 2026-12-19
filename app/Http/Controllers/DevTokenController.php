<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\Response;

class DevTokenController extends Controller
{
    public function index(CatalogService $catalogService): Response
    {
        abort_unless(app()->environment('local'), 404);

        return response()->view('dev.tokens', [
            'catalogPayload' => $catalogService->getPublicPayload(),
        ]);
    }
}
