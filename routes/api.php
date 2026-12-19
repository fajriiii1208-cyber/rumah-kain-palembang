<?php

use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PromoController;
use App\Http\Controllers\Api\QuoteController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'index']);
Route::get('/catalog', [CatalogController::class, 'index']);

Route::middleware('throttle:60,1')->group(function () {
    Route::post('/quote/atelier', [QuoteController::class, 'atelier']);
    Route::post('/quote/cabinet', [QuoteController::class, 'cabinet']);
    Route::post('/promo/check', [PromoController::class, 'check']);
});

Route::post('/orders', [OrderController::class, 'store'])->middleware('throttle:15,1');
