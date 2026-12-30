@extends('layouts.app')

@section('title', 'Order #' . $order->id)
@section('page_title', 'Order placed')
@section('page_subtitle', 'Your order is waiting for confirmation')

@section('content')
<style>
      html{
        scrollbar-width:none;
    }
</style>
<div class="mx-auto max-w-3xl space-y-5">
    <section class="card p-6 text-center">
        <span class="chipi mx-auto h-14 w-14 text-lg" style="--a:#10b981"><i class="fa-solid fa-check"></i></span>
        <h1 class="mt-4 text-2xl font-extrabold">Thank you for your order</h1>
        <p class="muted mt-2">Order #{{ $order->id }} · Status: {{ ucfirst($order->status) }}</p>
        <p class="muted mt-1 text-sm">Our team will review and confirm your order.</p>
    </section>

    <section class="card overflow-hidden">
        <div class="flex items-center justify-between gap-3 px-5 py-4">
            <h2 class="font-extrabold">Order items</h2>
            <span class="text-sm font-extrabold">Total: Rs {{ number_format((float) $order->total_amount, 2) }}</span>
        </div>
        <div class="divide-y" style="border-color:var(--line)">
            @foreach ($order->items as $item)
                <div class="flex items-center justify-between gap-4 px-5 py-4 text-sm">
                    <div>
                        <p class="font-semibold">{{ $item->product_name }}</p>
                        <p class="muted text-xs">Qty {{ $item->quantity }} · Rs {{ number_format((float) $item->price, 2) }} each</p>
                    </div>
                    <p class="whitespace-nowrap font-bold">Rs {{ number_format((float) $item->price * $item->quantity, 2) }}</p>
                </div>
            @endforeach
        </div>
        <div class="border-t px-5 py-4 text-sm" style="border-color:var(--line)">
            <p class="font-bold">{{ $order->customer_name }}</p>
            <p class="muted">{{ $order->phone }} · {{ $order->address }}</p>
        </div>
    </section>

    <a href="{{ route('home') }}" class="inline-flex rounded-xl bg-brand-500 px-5 py-3 text-sm font-bold text-white">Continue shopping</a>
</div>
@endsection
