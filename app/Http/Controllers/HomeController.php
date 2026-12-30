<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    /**
     * Display the website homepage.
     */
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->withCount([
                'products' => function ($query) {
                    $query->where('is_active', true);
                }
            ])
            ->orderBy('name')
            ->get();

        $products = Product::with('category')
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->latest()
            ->get();

        $latestProducts = Product::with('category')
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        $totalProducts = Product::where('is_active', true)->count();

        $totalCategories = Category::where('is_active', true)->count();

        return view('welcome', compact(
            'categories',
            'products',
            'latestProducts',
            'totalProducts',
            'totalCategories'
        ));
    }
}
