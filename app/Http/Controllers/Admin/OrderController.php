<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display all orders.
     */
    public function index()
    {
        $orders = Order::with(['items', 'user'])
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return redirect()
            ->route('admin.orders.index')
            ->with('error', 'Orders are created by customer checkout.');
    }

    /**
     * Store a new order.
     */
    public function store(Request $request)
    {
        return redirect()
            ->route('admin.orders.index')
            ->with('error', 'Orders are created through customer checkout.');
    }

    /**
     * Display order details.
     */
    public function show(string $id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Edit order.
     */
    public function edit(string $id)
    {
        $order = Order::with('items')->findOrFail($id);

        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Update order status and details.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'customer_name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'nullable', 'email', 'max:255'],
            'phone' => ['sometimes', 'required', 'string', 'max:30'],
            'address' => ['sometimes', 'required', 'string', 'max:1000'],
            'status' => [
                'required',
                'in:pending,confirmed,processing,shipped,completed,cancelled',
            ],
        ]);

        $order->update($validated);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order updated successfully!');
    }

    /**
     * Delete order.
     */
    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);

        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order deleted successfully!');
    }
}
