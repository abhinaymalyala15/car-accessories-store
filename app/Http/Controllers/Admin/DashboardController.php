<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $ordersCount = Order::count();
        $revenue = Order::whereIn('status', ['pending', 'processing', 'shipped', 'delivered'])->sum('total_amount');
        $lowStockCount = Product::where('status', 'active')->where('stock', '<=', 5)->where('stock', '>=', 0)->count();
        $pendingOrdersCount = Order::where('status', 'pending')->count();
        $recentOrders = Order::latest()->take(5)->get(['id', 'name', 'total_amount', 'status']);

        return view('admin.dashboard', compact(
            'ordersCount',
            'revenue',
            'lowStockCount',
            'pendingOrdersCount',
            'recentOrders',
        ));
    }
}
