<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * Display the logged-in customer's orders.
     */
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Show checkout page.
     */
    public function create()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $products = Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');
        $cartItems = collect($cart)->map(function ($item, $productId) use ($products) {
            $product = $products->get($productId);

            if (!$product || (int) $item['quantity'] < 1 || (int) $item['quantity'] > $product->stock) {
                return null;
            }

            return (object) [
                'id' => $product->id,
                'product' => $product,
                'quantity' => (int) $item['quantity'],
            ];
        });

        if ($cartItems->contains(null)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'A product in your cart is no longer available or has insufficient stock.');
        }

        $cartItems = $cartItems->values();
        $total = $cartItems->sum(fn ($item) => $item->product->price * $item->quantity);

        return view('orders.create', compact('cartItems', 'total'));
    }

    /**
     * Place a new order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($cart, $validated, $request) {
            $orderLines = [];
            $total = 0;

            // Recheck current prices and stock from the database.
            foreach ($cart as $productId => $cartItem) {
                $product = Product::whereKey($productId)
                    ->lockForUpdate()
                    ->first();

                if (!$product || !$product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'A product in your cart is no longer available.',
                    ]);
                }

                $quantity = (int) ($cartItem['quantity'] ?? 0);

                if ($quantity < 1 || $quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'Insufficient stock for ' . $product->name . '. Please update your cart.',
                    ]);
                }

                $price = (float) $product->price;
                $lineTotal = $price * $quantity;
                $total += $lineTotal;

                $orderLines[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $price,
                ];
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'customer_name' => $validated['customer_name'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            foreach ($orderLines as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'quantity' => $line['quantity'],
                    'price' => $line['price'],
                ]);

                $line['product']->decrement('stock', $line['quantity']);
            }

            return $order;
        });

        // Empty the cart only after the transaction succeeds.
        session()->forget('cart');

        return redirect()
            ->route('orders.show', $order->id)
            ->with('success', 'Your order has been placed successfully!');
    }

    /**
     * Display one order belonging to the logged-in customer.
     */
    public function show(string $id, Request $request)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->with('items')
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    /**
     * Customers cannot edit orders through this controller.
     */
    public function edit(string $id)
    {
        abort(404);
    }

    /**
     * Customers cannot update orders through this controller.
     */
    public function update(Request $request, string $id)
    {
        abort(404);
    }

    /**
     * Customers cannot delete orders through this controller.
     */
    public function destroy(string $id)
    {
        abort(404);
    }
}
