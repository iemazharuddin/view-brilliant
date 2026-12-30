@extends('layouts.app')

@section('title', 'Order #' . $order->id)
@section('page_title', 'Order #' . $order->id)
@section('page_subtitle', 'View order details')

@push('styles')
<style>
       html{
        scrollbar-width:none;
    }
    .pill { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:999px; font-size:11px; font-weight:700; color:var(--p); background:color-mix(in srgb, var(--p) 14%, transparent); }
    .pill::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .row { display:flex; align-items:flex-start; gap:12px; }
    .row .chipi { width:34px; height:34px; font-size:12px; border-radius:11px; }
    .row small { display:block; font-size:10px; font-weight:700; letter-spacing:.03em; text-transform:uppercase; color:var(--mut); }
    .row b { display:block; margin-top:1px; font-size:13px; font-weight:700; overflow-wrap:anywhere; }
    .items td, .items th { padding:10px 14px; font-size:12px; }
    .items th { font-size:11px; letter-spacing:.02em; text-transform:uppercase; }

    .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; height:38px; padding:0 18px; border-radius:12px; font-size:12px; font-weight:700; transition:transform .15s, filter .15s, background .15s, color .15s, box-shadow .15s; }
    .btn:hover { transform:translateY(-1px); }
    .btn-primary { color:#fff; background:linear-gradient(135deg,#3d5afe,#6d5dfc); box-shadow:0 10px 20px -8px rgba(61,90,254,.7); }
    .btn-accept  { color:#fff; background:linear-gradient(135deg,#10b981,#059669); box-shadow:0 10px 20px -8px rgba(16,185,129,.7); }
    .btn-primary:hover, .btn-accept:hover { filter:brightness(1.08); }
</style>
@endpush

@section('content')
@php
    $statusColors = [
        'pending' => '#f59e0b', 'confirmed' => '#06b6d4', 'processing' => '#3d5afe',
        'shipped' => '#8b5cf6', 'completed'  => '#10b981', 'cancelled'  => '#ef4444',
    ];
    $subtotal = $order->items->sum(fn ($i) => $i->price * $i->quantity);

    // [label, value, icon, color]
    $customer = [
        ['Name',    $order->customer_name,   'fa-user',           '#3d5afe'],
        ['Email',   $order->email ?: '—',    'fa-envelope',       '#8b5cf6'],
        ['Phone',   $order->phone ?: '—',    'fa-phone',          '#10b981'],
        ['Address', $order->address ?: '—',  'fa-location-dot',   '#f59e0b'],
    ];
@endphp

<div class="space-y-4">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="flex flex-wrap items-center gap-3 text-lg font-extrabold tracking-tight">
                Order #{{ $order->id }}
                <span class="pill" style="--p:{{ $statusColors[$order->status] ?? '#64748b' }}">{{ ucfirst($order->status) }}</span>
            </h1>
            <p class="muted mt-0.5 text-xs">Placed {{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-soft"><i class="fa-solid fa-arrow-left text-[10px]"></i> All orders</a>

            @if ($order->status === 'pending')
                <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="confirmed">
                    <button type="submit" class="btn btn-accept"><i class="fa-solid fa-check text-[10px]"></i> Accept order</button>
                </form>
            @endif

            <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-primary"><i class="fa-solid fa-pen text-[10px]"></i> Edit order</a>
        </div>
    </div>

    {{-- Customer + summary --}}
    <section class="grid gap-4 lg:grid-cols-[1.4fr_1fr]">
        <article class="card !rounded-2xl p-5">
            <h2 class="text-sm font-extrabold">Customer</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                @foreach ($customer as [$label, $value, $icon, $color])
                    <div class="row @if ($label === 'Address') sm:col-span-2 @endif">
                        <span class="chipi" style="--a:{{ $color }}"><i class="fa-solid {{ $icon }}"></i></span>
                        <div class="min-w-0"><small>{{ $label }}</small><b>{{ $value }}</b></div>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="card !rounded-2xl p-5">
            <h2 class="text-sm font-extrabold">Payment summary</h2>
            <dl class="mt-4 space-y-2.5 text-xs">
                <div class="flex items-center justify-between"><dt class="muted">Status</dt><dd><span class="pill" style="--p:{{ $statusColors[$order->status] ?? '#64748b' }}">{{ ucfirst($order->status) }}</span></dd></div>
                <div class="flex items-center justify-between"><dt class="muted">Items</dt><dd class="font-semibold">{{ $order->items->sum('quantity') }}</dd></div>
                <div class="flex items-center justify-between"><dt class="muted">Subtotal</dt><dd class="font-semibold">Rs {{ number_format($subtotal, 2) }}</dd></div>
                <div class="flex items-center justify-between border-t pt-3" style="border-color:var(--line)">
                    <dt class="text-sm font-extrabold">Total</dt>
                    <dd class="text-lg font-extrabold text-brand-500">Rs {{ number_format((float) $order->total_amount, 2) }}</dd>
                </div>
            </dl>
        </article>
    </section>

    {{-- Items --}}
    <section class="card overflow-hidden !rounded-2xl">
        <div class="px-5 py-3.5">
            <h2 class="text-sm font-extrabold">Items <span class="muted font-semibold">({{ $order->items->count() }})</span></h2>
        </div>
        <div class="overflow-x-auto">
            <table class="items min-w-full text-left">
                <thead style="background:var(--soft)">
                    <tr class="muted font-bold">
                        <th>Product</th><th>Price</th><th class="text-center">Qty</th><th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($order->items as $item)
                        <tr class="border-t transition hover:bg-[var(--soft)]" style="border-color:var(--line)">
                            <td class="font-semibold">{{ $item->product->name ?? $item->product_name ?? 'Deleted product' }}</td>
                            <td class="muted whitespace-nowrap">Rs {{ number_format((float) $item->price, 2) }}</td>
                            <td class="text-center"><span class="inline-grid min-w-7 place-items-center rounded-lg px-2 py-0.5 text-xs font-bold" style="background:var(--soft)">{{ $item->quantity }}</span></td>
                            <td class="whitespace-nowrap text-right font-bold">Rs {{ number_format((float) $item->price * $item->quantity, 2) }}</td>
                        </tr>
                    @empty
                        <tr class="border-t" style="border-color:var(--line)">
                            <td colspan="4" class="muted py-10 text-center text-xs">No items in this order.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection