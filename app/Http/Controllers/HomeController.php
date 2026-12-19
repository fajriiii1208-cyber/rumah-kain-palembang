<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(CatalogService $catalogService): View
    {
        return view('home', [
            'catalogPayload' => $catalogService->getPublicPayload(),
        ]);
    }
}
