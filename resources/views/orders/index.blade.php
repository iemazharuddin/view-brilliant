@extends('layouts.app')

@section('content')

<style>
      html{
        scrollbar-width:none;
    }
</style>
<div class="min-h-screen bg-slate-50 py-6 sm:py-10">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

        <div class="mb-6 overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 to-blue-700 p-6 text-white sm:p-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight sm:text-4xl">My Orders</h1>
                    <p class="mt-2 text-sm text-blue-100">View and track your orders.</p>
                </div>
                <a href="{{ route('home') }}" class="rounded-full bg-white px-5 py-2.5 text-sm font-bold text-slate-900 hover:bg-blue-50">
                    Continue Shopping
                </a>
            </div>
        </div>

        @if(session('success'))
            <div role="status" class="mb-4 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div role="alert" class="mb-4 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @forelse($orders as $order)
            @php
                $status = strtolower($order->status ?? 'pending');
                $color = match ($status) {
                    'completed', 'delivered', 'paid' => 'bg-green-100 text-green-700',
                    'processing', 'shipped', 'confirmed' => 'bg-blue-100 text-blue-700',
                    'cancelled', 'canceled', 'failed' => 'bg-red-100 text-red-700',
                    default => 'bg-amber-100 text-amber-700',
                };
            @endphp

            <article class="mb-3 grid grid-cols-2 items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-blue-300 hover:shadow-lg sm:grid-cols-4 sm:p-5">
                <div>
                    <p class="text-lg font-extrabold text-slate-900">#{{ $order->id }}</p>
                    <p class="text-xs text-slate-500">{{ $order->created_at?->format('d M Y') }}</p>
                </div>

                <div class="justify-self-end sm:justify-self-start">
                    <span class="inline-block rounded-full px-3 py-1 text-xs font-bold {{ $color }}">
                        {{ ucfirst($status) }}
                    </span>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Total</p>
                    <p class="font-bold text-slate-900">Rs. {{ number_format($order->total ?? 0, 2) }}</p>
                </div>

                <a href="{{ route('orders.show', $order->id) }}"
                   class="justify-self-end rounded-full bg-slate-900 px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-600">
                    View Details
                </a>
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center sm:p-14">
                <div class="mx-auto mb-4 grid h-16 w-16 place-items-center rounded-full bg-blue-50 text-3xl" aria-hidden="true">📦</div>
                <h2 class="text-xl font-bold text-slate-900">No Orders Yet</h2>
                <p class="mt-2 text-sm text-slate-500">Your orders will appear here after checkout.</p>
                <a href="{{ route('home') }}" class="mt-5 inline-block rounded-full bg-blue-600 px-6 py-3 text-sm font-bold text-white hover:bg-blue-700">
                    Start Shopping
                </a>
            </div>
        @endforelse

        @if($orders->hasPages())
            <div class="mt-6">{{ $orders->links() }}</div>
        @endif

    </div>
</div>
@endsection