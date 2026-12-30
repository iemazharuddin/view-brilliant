<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display shopping cart.
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $cartItems = collect();
        $validCart = [];

        foreach ($cart as $productId => $cartItem) {
            $product = $products->get($productId);

            if (!$product || !$product->is_active) {
                continue;
            }

            $validCart[$productId] = $cartItem;
            $cartItems->push((object) [
                'id' => $product->id,
                'product' => $product,
                'quantity' => (int) $cartItem['quantity'],
            ]);
        }

        if (count($validCart) !== count($cart)) {
            session()->put('cart', $validCart);
            session()->flash('error', 'Unavailable products were removed from your cart.');
        }

        $total = $cartItems->sum(fn ($item) => $item->product->price * $item->quantity);

        return view('cart.index', compact('cartItems', 'total'));
    }

    /**
     * Add product to cart.
     */
    public function add(Request $request, string $id)
    {
        $product = Product::where('is_active', true)
            ->findOrFail($id);

        $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $quantity = (int) $request->input('quantity', 1);
        $cart = session()->get('cart', []);

        $existingQuantity = $cart[$id]['quantity'] ?? 0;

        if ($existingQuantity + $quantity > $product->stock) {
            return redirect()->route('cart.index')->with(
                'error',
                'Not enough stock available for this product.'
            );
        }

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'image' => $product->image,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Product added to cart successfully!');
    }

    /**
     * Update cart quantity.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:increase,decrease'],
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return back()->with('error', 'Product not found in cart.');
        }

        $product = Product::find($id);
        $quantity = (int) $cart[$id]['quantity'] + ($validated['action'] === 'increase' ? 1 : -1);

        if ($quantity < 1) {
            return back()->with('error', 'Cart quantity must be at least one.');
        }

        if (!$product || !$product->is_active) {
            unset($cart[$id]);

            session()->put('cart', $cart);

            return back()->with('error', 'This product is no longer available.');
        }

        if ($quantity > 99 || $quantity > $product->stock) {
            return back()->with('error', 'Requested quantity exceeds available stock.');
        }

        $cart[$id]['quantity'] = $quantity;

        session()->put('cart', $cart);

        return back()->with('success', 'Cart updated successfully!');
    }

    /**
     * Remove product from cart.
     */
    public function remove(string $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Product removed from cart!');
    }

    /**
     * Clear entire cart.
     */
    public function clear()
    {
        session()->forget('cart');

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cart cleared successfully!');
    }
}
