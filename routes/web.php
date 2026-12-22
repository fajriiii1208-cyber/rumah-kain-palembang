<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FabricController as AdminFabricController;
use App\Http\Controllers\Admin\FlyerCardController as AdminFlyerCardController;
use App\Http\Controllers\Admin\FlyerController as AdminFlyerController;
use App\Http\Controllers\Admin\FlyerItemController as AdminFlyerItemController;
use App\Http\Controllers\Admin\FlyerSectionController as AdminFlyerSectionController;
use App\Http\Controllers\Admin\GarmentController as AdminGarmentController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PromoController as AdminPromoController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Buyer\AuthController as BuyerAuthController;
use App\Http\Controllers\BuyerPanelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InternalStudioController;
use App\Http\Controllers\KabarController;
use App\Http\Controllers\OrderReceiptController;
use Illuminate\Support\Facades\Route;

// Etalase publik, kabar mingguan, & nota digital
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kabar', [KabarController::class, 'show'])->name('kabar.show');
Route::get('/nota/{order_code}', [OrderReceiptController::class, 'show'])->name('receipt.show');

// Panel Pembeli (wajib login akun pembeli)
Route::prefix('pembeli')->name('buyer.')->group(function () {
    Route::get('/login', [BuyerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [BuyerAuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');
    Route::get('/daftar', [BuyerAuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [BuyerAuthController::class, 'register'])
        ->middleware('throttle:6,1')
        ->name('register.submit');

    Route::middleware('buyer.auth')->group(function () {
        Route::get('/', [BuyerPanelController::class, 'index'])->name('dashboard');
        Route::post('/lacak', [BuyerPanelController::class, 'track'])
            ->middleware('throttle:20,1')
            ->name('track');
        Route::post('/logout', [BuyerAuthController::class, 'logout'])->name('logout');
    });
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
        Route::get('/fabrics/create', [AdminFabricController::class, 'create'])->name('fabrics.create');
        Route::post('/fabrics', [AdminFabricController::class, 'store'])->name('fabrics.store');
        Route::get('/fabrics/{fabric}/edit', [AdminFabricController::class, 'edit'])->name('fabrics.edit');
        Route::put('/fabrics/{fabric}', [AdminFabricController::class, 'update'])->name('fabrics.update');
        Route::delete('/fabrics/{fabric}', [AdminFabricController::class, 'destroy'])->name('fabrics.destroy');

        Route::get('/garments', [AdminGarmentController::class, 'index'])->name('garments.index');
        Route::get('/garments/create', [AdminGarmentController::class, 'create'])->name('garments.create');
        Route::post('/garments', [AdminGarmentController::class, 'store'])->name('garments.store');
        Route::get('/garments/{garment}/edit', [AdminGarmentController::class, 'edit'])->name('garments.edit');
        Route::put('/garments/{garment}', [AdminGarmentController::class, 'update'])->name('garments.update');
        Route::delete('/garments/{garment}', [AdminGarmentController::class, 'destroy'])->name('garments.destroy');

        Route::get('/promos', [AdminPromoController::class, 'index'])->name('promos.index');
        Route::put('/promos/{promo}', [AdminPromoController::class, 'update'])->name('promos.update');

        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

        // Kabar & Brosur Mingguan (halaman publik /kabar)
        Route::get('/kabar', [AdminFlyerController::class, 'index'])->name('flyer.index');
        Route::put('/kabar/header', [AdminFlyerController::class, 'updateHeader'])->name('flyer.header.update');

        Route::get('/kabar/kartu/tambah', [AdminFlyerCardController::class, 'create'])->name('flyer.cards.create');
        Route::post('/kabar/kartu', [AdminFlyerCardController::class, 'store'])->name('flyer.cards.store');
        Route::get('/kabar/kartu/{card}/edit', [AdminFlyerCardController::class, 'edit'])->name('flyer.cards.edit');
        Route::put('/kabar/kartu/{card}', [AdminFlyerCardController::class, 'update'])->name('flyer.cards.update');
        Route::delete('/kabar/kartu/{card}', [AdminFlyerCardController::class, 'destroy'])->name('flyer.cards.destroy');
        Route::post('/kabar/kartu/{card}/urutkan', [AdminFlyerCardController::class, 'move'])->name('flyer.cards.move');

        Route::get('/kabar/bagian/tambah', [AdminFlyerSectionController::class, 'create'])->name('flyer.sections.create');
        Route::post('/kabar/bagian', [AdminFlyerSectionController::class, 'store'])->name('flyer.sections.store');
        Route::get('/kabar/bagian/{section}/edit', [AdminFlyerSectionController::class, 'edit'])->name('flyer.sections.edit');
        Route::put('/kabar/bagian/{section}', [AdminFlyerSectionController::class, 'update'])->name('flyer.sections.update');
        Route::delete('/kabar/bagian/{section}', [AdminFlyerSectionController::class, 'destroy'])->name('flyer.sections.destroy');
        Route::post('/kabar/bagian/{section}/urutkan', [AdminFlyerSectionController::class, 'move'])->name('flyer.sections.move');

        Route::get('/kabar/bagian/{section}/item/tambah', [AdminFlyerItemController::class, 'create'])->name('flyer.items.create');
        Route::post('/kabar/bagian/{section}/item', [AdminFlyerItemController::class, 'store'])->name('flyer.items.store');
        Route::get('/kabar/bagian/{section}/item/{item}/edit', [AdminFlyerItemController::class, 'edit'])->name('flyer.items.edit');
        Route::put('/kabar/bagian/{section}/item/{item}', [AdminFlyerItemController::class, 'update'])->name('flyer.items.update');
        Route::delete('/kabar/bagian/{section}/item/{item}', [AdminFlyerItemController::class, 'destroy'])->name('flyer.items.destroy');
        Route::post('/kabar/bagian/{section}/item/{item}/urutkan', [AdminFlyerItemController::class, 'move'])->name('flyer.items.move');
    });
});

// Semua alamat lain ditangani di sini: 404 biasa, kecuali panel internal
// pengembang yang hanya aktif di APP_ENV=local dengan path rahasia dari .env.
Route::fallback(InternalStudioController::class);
