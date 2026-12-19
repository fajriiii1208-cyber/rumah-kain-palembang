<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\FlyerService;
use Illuminate\View\View;

class KabarController extends Controller
{
    public function show(FlyerService $flyer): View
    {
        return view('kabar.show', $flyer->getPublicData());
    }
}
