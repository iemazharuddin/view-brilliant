@extends('layouts.app')

@section('title', 'Edit Order #' . $order->id)
@section('page_title', 'Edit Order #' . $order->id)
@section('page_subtitle', 'Update status and customer details')

@push('styles')
<style>
       html{
        scrollbar-width:none;
    }
    .field { width:100%; border-radius:12px; border:1px solid var(--line); background:var(--card); padding:10px 12px; font-size:13px; color:var(--txt); transition:border-color .15s, box-shadow .15s; }
    .field:focus { outline:none; border-color:#3d5afe; box-shadow:0 0 0 3px rgba(61,90,254,.15); }
    .lbl { display:block; margin-bottom:6px; font-size:11px; font-weight:700; letter-spacing:.03em; text-transform:uppercase; color:var(--mut); }

    /* Status chips */
    .st { cursor:pointer; }
    .st span { display:inline-flex; align-items:center; gap:6px; padding:7px 14px; border-radius:999px; font-size:12px; font-weight:700; color:var(--c); background:color-mix(in srgb, var(--c) 10%, transparent); border:1px solid color-mix(in srgb, var(--c) 25%, transparent); transition:background .15s, color .15s, box-shadow .15s; }
    .st span::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .st:hover span { background:color-mix(in srgb, var(--c) 20%, transparent); }
    .st input:checked + span { color:#fff; background:var(--c); border-color:var(--c); box-shadow:0 8px 16px -8px var(--c); }
    .st input:focus-visible + span { outline:2px solid #3d5afe; outline-offset:2px; }

    /* Items table */
    .items td, .items th { padding:10px 14px; font-size:12px; }
    .items th { font-size:11px; letter-spacing:.02em; text-transform:uppercase; }

    /* Buttons */
    .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; height:40px; padding:0 20px; border-radius:12px; font-size:13px; font-weight:700; transition:transform .15s, filter .15s, box-shadow .15s; }
    .btn:hover { transform:translateY(-1px); }
    .btn-primary { color:#fff; background:linear-gradient(135deg,#3d5afe,#6d5dfc); box-shadow:0 10px 20px -8px rgba(61,90,254,.7); }
    .btn-primary:hover { filter:brightness(1.08); }
    .btn-cancel { color:#dc2626; background:color-mix(in srgb, #ef4444 12%, transparent); }
    .btn-cancel:hover { background:#ef4444; color:#fff; box-shadow:0 10px 20px -8px rgba(239,68,68,.7); }
</style>
@endpush

@section('content')
@php
    $statuses = [
        'pending'    => '#f59e0b',
        'confirmed'  => '#06b6d4',
        'processing' => '#3d5afe',
        'shipped'    => '#8b5cf6',
        'completed'  => '#10b981',
        'cancelled'  => '#ef4444',
    ];
    $current = old('status', $order->status);
    $total   = $order->items->sum(fn ($i) => $i->price * $i->quantity);
@endphp

<div class="mx-auto max-w-3xl space-y-4">
    <a href="{{ route('admin.orders.show', $order) }}" class="btn-soft inline-flex h-9 items-center gap-2 rounded-[10px] px-4 text-xs font-bold">
        <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to order
    </a>

    @if ($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-xs font-medium text-red-600 dark:text-red-400">
            <ul class="list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- Status --}}
        <section class="card !rounded-2xl p-5">
            <h2 class="lbl">Order status</h2>
            <div class="flex flex-wrap gap-2">
                @foreach ($statuses as $status => $color)
                    <label class="st" style="--c:{{ $color }}">
                        <input type="radio" name="status" value="{{ $status }}" class="sr-only" @checked($current === $status)>
                        <span>{{ ucfirst($status) }}</span>
                    </label>
                @endforeach
            </div>
        </section>

        {{-- Customer --}}
        <section class="card !rounded-2xl p-5">
            <h2 class="lbl">Customer details</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="customer_name" class="lbl">Name</label>
                    <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', $order->customer_name ?? $order->user->name ?? '') }}" class="field">
                </div>
                <div>
                    <label for="email" class="lbl">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $order->email) }}" class="field">
                </div>
                <div class="sm:col-span-2">
                    <label for="phone" class="lbl">Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $order->phone) }}" class="field">
                </div>
                <div class="sm:col-span-2">
                    <label for="address" class="lbl">Shipping address</label>
                    <textarea id="address" name="address" rows="3" class="field">{{ old('address', $order->address) }}</textarea>
                </div>
            </div>
        </section>

        {{-- Items --}}
        <section class="card overflow-hidden !rounded-2xl">
            <div class="flex items-center justify-between px-5 py-3.5">
                <h2 class="text-sm font-extrabold">Order items <span class="muted font-semibold">({{ $order->items->count() }})</span></h2>
            </div>
            <div class="overflow-x-auto">
                <table class="items min-w-full text-left">
                    <thead style="background:var(--soft)">
                        <tr class="muted font-bold">
                            <th>Product</th><th>Price</th><th class="text-center">Qty</th><th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr class="border-t transition hover:bg-[var(--soft)]" style="border-color:var(--line)">
                                <td class="font-semibold">{{ $item->product->name ?? $item->product_name ?? 'Deleted product' }}</td>
                                <td class="muted whitespace-nowrap">Rs {{ number_format($item->price, 2) }}</td>
                                <td class="text-center"><span class="inline-grid min-w-7 place-items-center rounded-lg px-2 py-0.5 text-xs font-bold" style="background:var(--soft)">{{ $item->quantity }}</span></td>
                                <td class="whitespace-nowrap text-right font-bold">Rs {{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t" style="border-color:var(--line);background:var(--soft)">
                            <td colspan="3" class="text-right text-xs font-bold">Total</td>
                            <td class="whitespace-nowrap text-right text-sm font-extrabold text-brand-500">Rs {{ number_format($total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        {{-- Actions --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-cancel"><i class="fa-solid fa-xmark text-xs"></i> Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check text-xs"></i> Update order</button>
        </div>
    </form>
</div>
@endsection