<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Dashboard statistics
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $totalOrders = Order::count();

        $totalCustomers = User::count();

        // Active products
        $activeProducts = Product::where('is_active', true)->count();

        // Pending orders
        $pendingOrders = Order::where('status', 'pending')->count();

        // Total sales from completed orders
        $totalSales = Order::where('status', 'completed')
            ->sum('total_amount');

        $stats = [
            'products' => $totalProducts,
            'categories' => $totalCategories,
            'orders' => $totalOrders,
            'customers' => $totalCustomers,
            'active_products' => $activeProducts,
            'pending_orders' => $pendingOrders,
            'sales' => $totalSales,
        ];

        $categories = Category::withCount('products')
            ->orderBy('name')
            ->get();

        // Recent orders
        $recentOrders = Order::with(['user', 'items'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'categories', 'recentOrders'));
    }
}
