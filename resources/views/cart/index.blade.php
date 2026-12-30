@extends('layouts.app')

@section('title', 'Shopping Cart')
@section('page_title', 'Shopping Cart')
@section('page_subtitle', 'Review your items before checkout')

@push('styles')
<style>
    .qty { display:inline-flex; align-items:center; border:1px solid var(--line); border-radius:999px; background:var(--soft); }
    .qty button { display:grid; place-items:center; width:28px; height:28px; border-radius:999px; font-size:12px; color:var(--txt); transition:background .15s, color .15s; }
    .qty button:hover:not(:disabled) { background:#3d5afe; color:#fff; }
    .qty button:disabled { opacity:.35; cursor:not-allowed; }
    .qty span { min-width:28px; text-align:center; font-size:12px; font-weight:700; }
    .rm { display:grid; place-items:center; width:30px; height:30px; border-radius:9px; font-size:11px; color:var(--mut); transition:background .15s, color .15s; }
    .rm:hover { background:rgba(239,68,68,.12); color:#ef4444; }

    /* Modern delete card (layout ke dialog ko style karta hai) */
    #deleteConfirmModal { max-width:330px; border-radius:24px; overflow:hidden; box-shadow:0 30px 60px -20px rgba(0,0,0,.55); }
    #deleteConfirmModal::backdrop { background:rgba(8,12,28,.55); -webkit-backdrop-filter:blur(6px); backdrop-filter:blur(6px); }
    #deleteConfirmModal[open] { animation:dlgIn .2s ease; }
    @keyframes dlgIn { from { opacity:0; transform:translateY(10px) scale(.96); } to { opacity:1; transform:none; } }
    #deleteConfirmModal > div { padding:26px 22px 20px; text-align:center; }
    #deleteConfirmModal .flex.items-start { flex-direction:column; align-items:center; gap:14px; }
    #deleteConfirmModal .grid { width:54px; height:54px; border-radius:18px; font-size:19px; color:#ef4444; box-shadow:0 0 0 8px rgba(239,68,68,.09); }
    #deleteConfirmTitle { font-size:15px; }
    #deleteConfirmMessage { font-size:12px; }
    #deleteConfirmModal .justify-end { justify-content:stretch; gap:8px; margin-top:20px; }
    #deleteConfirmModal .justify-end button { flex:1; padding:10px 0; border-radius:12px; font-size:12px; }
    #deleteConfirmModal [data-delete-confirm] { box-shadow:0 10px 20px -8px rgba(220,38,38,.6); }
    @media (prefers-reduced-motion: reduce) { #deleteConfirmModal[open] { animation:none; } }
</style>
@endpush

@section('content')
@php
    $subtotal  = $cartItems->sum(fn ($item) => $item->product->price * $item->quantity);
    $shipping  = 0;
    $total     = $subtotal + $shipping;
    $itemCount = $cartItems->sum('quantity');
@endphp

@foreach (['success' => 'emerald', 'error' => 'red'] as $key => $tone)
    @if (session($key))
        <div class="rounded-xl border border-{{ $tone }}-500/30 bg-{{ $tone }}-500/10 px-3.5 py-2.5 text-xs font-medium text-{{ $tone }}-600 dark:text-{{ $tone }}-400">{{ session($key) }}</div>
    @endif
@endforeach

@if ($cartItems->isEmpty())
    <div class="card !rounded-2xl px-6 py-12 text-center">
        <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-brand-500/10 text-xl text-brand-500"><i class="fa-solid fa-bag-shopping"></i></span>
        <p class="mt-4 text-sm font-extrabold">Your cart is empty</p>
        <p class="muted mt-1 text-xs">Add a few products and they will show up here.</p>
        <a href="{{ route('home') }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-brand-600 to-brand-500 px-5 py-2.5 text-xs font-bold text-white shadow-md shadow-brand-500/30 transition hover:brightness-110">
            Continue shopping <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
    </div>
@else
    <div class="grid gap-4 lg:grid-cols-[1fr_320px]">

        {{-- Items --}}
        <section class="card overflow-hidden !rounded-2xl">
            <div class="flex items-center justify-between px-4 py-3.5">
                <h2 class="text-sm font-extrabold">Cart items <span class="muted font-semibold">({{ $itemCount }})</span></h2>
                <a href="{{ route('home') }}" class="text-xs font-bold text-brand-500 hover:underline"><i class="fa-solid fa-arrow-left mr-1 text-[10px]"></i>Continue shopping</a>
            </div>

            <ul>
                @foreach ($cartItems as $item)
                    @php $product = $item->product; @endphp
                    <li class="flex flex-wrap items-center gap-x-4 gap-y-3 border-t px-4 py-3" style="border-color:var(--line)">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/80x80?text=No+Image' }}"
                             alt="{{ $product->name }}" loading="lazy"
                             class="h-14 w-14 shrink-0 rounded-xl border object-cover" style="border-color:var(--line)">

                        <div class="min-w-0 flex-1 basis-40">
                            <h3 class="truncate text-[13px] font-bold leading-tight">{{ $product->name }}</h3>
                            <p class="muted mt-0.5 text-xs">Rs {{ number_format($product->price, 2) }}</p>
                        </div>

                        <div class="qty">
                            <form method="POST" action="{{ route('cart.update', $item->id) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="action" value="decrease">
                                <button type="submit" aria-label="Decrease quantity" @disabled($item->quantity <= 1)><i class="fa-solid fa-minus"></i></button>
                            </form>
                            <span>{{ $item->quantity }}</span>
                            <form method="POST" action="{{ route('cart.update', $item->id) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="action" value="increase">
                                <button type="submit" aria-label="Increase quantity"><i class="fa-solid fa-plus"></i></button>
                            </form>
                        </div>

                        <p class="w-28 text-right text-[13px] font-extrabold">Rs {{ number_format($product->price * $item->quantity, 2) }}</p>

                        <form method="POST" action="{{ route('cart.remove', $item->id) }}" data-confirm-delete="Remove “{{ $product->name }}” from your cart?">
                            @csrf @method('DELETE')
                            <button type="submit" class="rm" title="Remove" aria-label="Remove {{ $product->name }}"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- Summary --}}
        <aside class="card h-fit !rounded-2xl p-4 lg:sticky lg:top-24">
            <h2 class="text-sm font-extrabold">Order summary</h2>

            <dl class="mt-3 space-y-2 text-xs">
                <div class="flex justify-between"><dt class="muted">Subtotal ({{ $itemCount }} {{ \Illuminate\Support\Str::plural('item', $itemCount) }})</dt><dd class="font-semibold">Rs {{ number_format($subtotal, 2) }}</dd></div>
                <div class="flex justify-between"><dt class="muted">Shipping</dt><dd class="font-semibold {{ $shipping > 0 ? '' : 'text-emerald-500' }}">{{ $shipping > 0 ? 'Rs ' . number_format($shipping, 2) : 'Free' }}</dd></div>
                <div class="flex items-center justify-between border-t pt-3 text-sm font-extrabold" style="border-color:var(--line)"><dt>Total</dt><dd>Rs {{ number_format($total, 2) }}</dd></div>
            </dl>

            <a href="{{ route('orders.create') }}" class="mt-4 flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-brand-500 py-2.5 text-xs font-bold text-white shadow-md shadow-brand-500/30 transition hover:brightness-110">
                Proceed to checkout <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </aside>
    </div>
@endif
@endsection