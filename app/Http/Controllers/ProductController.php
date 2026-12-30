<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display all active products.
     */
    public function index(Request $request)
    {
        $query = Product::with('category')
            ->where('is_active', true)
            ->whereHas('category', function ($categoryQuery) {
                $categoryQuery->where('is_active', true);
            });

        // Search products by name, SKU or description.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter products by category.
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category)
                    ->where('is_active', true);
            });
        }

        // Sort products.
        switch ($request->get('sort')) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price', 'desc');
                break;

            case 'name':
                $query->orderBy('name', 'asc');
                break;

            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.index', compact(
            'products',
            'categories'
        ));
    }

    /**
     * Show create product page.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Products are created through admin panel.
     */
    public function store(Request $request)
    {
        abort(404);
    }

    /**
     * Display product details.
     */
    public function show(string $id)
    {
        $product = Product::with('category')
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->findOrFail($id);

        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('admin.products.show', compact(
            'product',
            'relatedProducts'
        ));
    }

    /**
     * Products are edited through admin panel.
     */
    public function edit(string $id)
    {
        abort(404);
    }

    /**
     * Products are updated through admin panel.
     */
    public function update(Request $request, string $id)
    {
        abort(404);
    }

    /**
     * Products are deleted through admin panel.
     */
    public function destroy(string $id)
    {
        abort(404);
    }
}
