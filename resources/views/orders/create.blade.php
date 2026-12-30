@extends('layouts.app')

@section('title', 'Checkout')
@section('page_title', 'Checkout')
@section('page_subtitle', 'Confirm your details and place your order')

@push('styles')
<style>
    html{
        scrollbar-width:none;
    }
    .lbl { display:block; margin-bottom:6px; font-size:11px; font-weight:700; letter-spacing:.03em; text-transform:uppercase; color:var(--mut); }
    .field { width:100%; border-radius:12px; border:1px solid var(--line); background:var(--card); padding:10px 12px; font-size:13px; color:var(--txt); transition:border-color .15s, box-shadow .15s; }
    .field.has-icon { padding-left:38px; }
    .field:focus { outline:none; border-color:#3d5afe; box-shadow:0 0 0 3px rgba(61,90,254,.15); }
    .field-ico { position:absolute; left:13px; top:50%; transform:translateY(-50%); font-size:12px; color:var(--mut); pointer-events:none; }
    .field-wrap { position:relative; }
    .field-wrap.top .field-ico { top:15px; transform:none; }

    .btn-place { display:flex; align-items:center; justify-content:center; gap:8px; width:100%; height:44px; border-radius:12px; font-size:13px; font-weight:700; color:#fff;
        background:linear-gradient(135deg,#3d5afe,#6d5dfc); box-shadow:0 12px 24px -10px rgba(61,90,254,.75); transition:transform .15s, filter .15s; }
    .btn-place:hover { transform:translateY(-1px); filter:brightness(1.08); }
    .thumb { width:44px; height:44px; flex:none; border-radius:12px; border:1px solid var(--line); object-fit:cover; }
    .step { display:grid; place-items:center; width:22px; height:22px; border-radius:50%; font-size:11px; font-weight:800; color:#fff; background:linear-gradient(135deg,#3d5afe,#6d5dfc); }
</style>
@endpush

@section('content')
@php
    $user = auth()->user();

    // [name, label, type, icon, required, maxlength, default value]
    $fields = [
        ['customer_name', 'Full name', 'text',  'fa-user',     true,  255, $user->name],
        ['email',         'Email',     'email', 'fa-envelope', false, 255, $user->email],
        ['phone',         'Phone',     'text',  'fa-phone',    true,  30,  ''],
    ];
    $itemCount = $cartItems->sum('quantity');
@endphp

<div class="mx-auto grid max-w-5xl gap-4 lg:grid-cols-[1.3fr_1fr]">

    {{-- Delivery details --}}
    <form method="POST" action="{{ route('orders.store') }}" class="card space-y-4 !rounded-2xl p-5">
        @csrf

        <div class="flex items-center gap-3">
            <span class="step">1</span>
            <div>
                <h1 class="text-sm font-extrabold leading-tight">Delivery details</h1>
                <p class="muted text-xs">Where should we send your order?</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-xs font-medium text-red-600 dark:text-red-400">
                <ul class="list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($fields as [$name, $label, $type, $icon, $required, $max, $default])
                <div class="{{ $name === 'customer_name' ? 'sm:col-span-2' : '' }}">
                    <label for="{{ $name }}" class="lbl">{{ $label }}@unless ($required) <span class="font-medium normal-case">(optional)</span>@endunless</label>
                    <div class="field-wrap">
                        <i class="fa-solid {{ $icon }} field-ico"></i>
                        <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" maxlength="{{ $max }}" @required($required)
                               value="{{ old($name, $default) }}" class="field has-icon">
                    </div>
                </div>
            @endforeach

            <div class="sm:col-span-2">
                <label for="address" class="lbl">Delivery address</label>
                <div class="field-wrap top">
                    <i class="fa-solid fa-location-dot field-ico"></i>
                    <textarea id="address" name="address" rows="3" maxlength="1000" required class="field has-icon">{{ old('address') }}</textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-place"><i class="fa-solid fa-lock text-xs"></i> Place order</button>
        <p class="muted text-center text-[11px]">You will pay when your order is delivered or confirmed by our team.</p>
    </form>

    {{-- Summary --}}
    <aside class="card h-fit !rounded-2xl p-5 lg:sticky lg:top-24">
        <div class="flex items-center gap-3">
            <span class="step">2</span>
            <h2 class="text-sm font-extrabold">Order summary <span class="muted font-semibold">({{ $itemCount }})</span></h2>
        </div>

        <ul class="mt-3">
            @foreach ($cartItems as $item)
                @php $product = $item->product; @endphp
                <li class="flex items-center gap-3 border-t py-3" style="border-color:var(--line)">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/88x88?text=-' }}" alt="" loading="lazy" class="thumb">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[13px] font-semibold leading-tight">{{ $product->name }}</p>
                        <p class="muted text-xs">Qty {{ $item->quantity }} × Rs {{ number_format((float) $product->price, 2) }}</p>
                    </div>
                    <p class="whitespace-nowrap text-[13px] font-bold">Rs {{ number_format((float) $product->price * $item->quantity, 2) }}</p>
                </li>
            @endforeach
        </ul>

        <dl class="space-y-2 border-t pt-3 text-xs" style="border-color:var(--line)">
            <div class="flex justify-between"><dt class="muted">Shipping</dt><dd class="font-semibold text-emerald-500">Free</dd></div>
            <div class="flex items-center justify-between pt-1 text-sm font-extrabold"><dt>Total</dt><dd class="text-base text-brand-500">Rs {{ number_format((float) $total, 2) }}</dd></div>
        </dl>

        <a href="{{ route('cart.index') }}" class="btn-soft mt-4 flex h-9 items-center justify-center gap-2 rounded-[10px] text-xs font-bold"><i class="fa-solid fa-arrow-left text-[10px]"></i> Back to cart</a>
    </aside>
</div>
@endsection