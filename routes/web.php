<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FabricController as AdminFabricController;
use App\Http\Controllers\Admin\GarmentController as AdminGarmentController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PromoController as AdminPromoController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\BuyerPanelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InternalStudioController;
use App\Http\Controllers\OrderReceiptController;
use Illuminate\Support\Facades\Route;

// Etalase publik & nota digital
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/nota/{order_code}', [OrderReceiptController::class, 'show'])->name('receipt.show');

// Panel Pembeli
Route::prefix('pembeli')->name('buyer.')->group(function () {
    Route::get('/', [BuyerPanelController::class, 'index'])->name('dashboard');
    Route::post('/lacak', [BuyerPanelController::class, 'track'])
        ->middleware('throttle:20,1')
        ->name('track');
});

// Panel Penjual (nama rute internal memakai awalan admin.*)
Route::prefix('penjual')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

        Route::get('/fabrics', [AdminFabricController::class, 'index'])->name('fabrics.index');
        Route::get('/fabrics/{fabric}/edit', [AdminFabricController::class, 'edit'])->name('fabrics.edit');
        Route::put('/fabrics/{fabric}', [AdminFabricController::class, 'update'])->name('fabrics.update');

        Route::get('/garments', [AdminGarmentController::class, 'index'])->name('garments.index');
        Route::get('/garments/{garment}/edit', [AdminGarmentController::class, 'edit'])->name('garments.edit');
        Route::put('/garments/{garment}', [AdminGarmentController::class, 'update'])->name('garments.update');

        Route::get('/promos', [AdminPromoController::class, 'index'])->name('promos.index');
        Route::put('/promos/{promo}', [AdminPromoController::class, 'update'])->name('promos.update');

        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });
});

// Semua alamat lain ditangani di sini: 404 biasa, kecuali panel internal
// pengembang yang hanya aktif di APP_ENV=local dengan path rahasia dari .env.
Route::fallback(InternalStudioController::class);
