<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Fabric;
use App\Models\GarmentStyle;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalOrders = Order::query()->count();
        $pendingOrders = Order::query()->where('status', OrderStatus::PENDING->value)->count();
        $revenueEstimate = (int) Order::query()->where('status', '!=', OrderStatus::CANCELLED->value)->sum('grand_total');
        $recentOrders = Order::query()->latestFirst()->limit(5)->get();
        $fabricCount = Fabric::query()->count();
        $garmentCount = GarmentStyle::query()->count();

        return view('admin.dashboard', [
            'totalOrders' => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'revenueEstimate' => $revenueEstimate,
            'recentOrders' => $recentOrders,
            'fabricCount' => $fabricCount,
            'garmentCount' => $garmentCount,
        ]);
    }
}
