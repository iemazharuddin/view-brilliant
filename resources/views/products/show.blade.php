@extends('layouts.app')

@section('title', $product->name . ' - View Brilliant')

@section('content')
@php
    $hasStock = isset($product->stock);
    $soldOut = $hasStock && $product->stock <= 0;
    $max = $hasStock && $product->stock > 0 ? $product->stock : 99;
@endphp

{{-- Text aur borders layout ka rang lete hain, is liye dark aur light dono mode chalte hain --}}
<style>
    
      html{
        scrollbar-width:none;
    }

.pv{max-width:960px;margin:0 auto;padding:4px;color:inherit}
.pv a{color:inherit;text-decoration:none}
.pv .crumb{font-size:12px;opacity:.65;margin-bottom:12px}
.pv .box{background:rgba(127,140,180,.08);border:1px solid rgba(127,140,180,.2);border-radius:18px}
.pv .main{display:grid;grid-template-columns:5fr 6fr;gap:24px;padding:16px}
.pv .photo{height:300px;display:flex;align-items:center;justify-content:center;background:#fff;border-radius:14px;padding:16px;color:#64748b}
.pv img{max-width:100%;max-height:100%;object-fit:contain}
.pv .info{align-self:center;min-width:0}
.pv .tag{display:inline-block;font-size:12px;font-weight:600;padding:4px 12px;margin-right:6px;border-radius:99px;background:rgba(91,110,255,.18)}
.pv .ok{background:rgba(34,197,94,.16);color:#22c55e}
.pv .no{background:rgba(239,68,68,.16);color:#ef4444}
.pv h1{font-size:24px;font-weight:700;margin:12px 0 4px;color:inherit}
.pv .price{font-size:26px;font-weight:800;color:#6d83ff;margin:8px 0}
.pv .desc{font-size:14px;line-height:1.7;opacity:.75}
.pv form{display:flex;gap:10px;margin:18px 0 12px}
.pv .qty{display:flex;align-items:center;border:1px solid rgba(127,140,180,.35);border-radius:10px;overflow:hidden}
.pv .qty button{width:34px;height:42px;background:none;border:0;color:inherit;font-size:18px;cursor:pointer}
.pv .qty input{width:42px;background:transparent;border:0;color:inherit;text-align:center;font-weight:700;-moz-appearance:textfield;appearance:textfield}
.pv .qty input::-webkit-inner-spin-button{display:none}
.pv .add{flex:1;border:0;border-radius:10px;background:linear-gradient(135deg,#4666f5,#7c4df0);color:#fff;font-weight:600;cursor:pointer}
.pv .add:disabled{opacity:.4;cursor:not-allowed}
.pv .back{font-size:13px;opacity:.7}
.pv h2{font-size:18px;font-weight:700;margin:24px 0 12px;color:inherit}
.pv .rel{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
.pv .rel a{padding:8px}
.pv .rel .photo{height:120px;padding:8px;font-size:12px}
.pv .rel p{font-size:13px;margin-top:6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.pv .rel b{font-size:14px;color:#6d83ff}
@media(max-width:900px){.pv .main{grid-template-columns:1fr}.pv .rel{grid-template-columns:repeat(2,minmax(0,1fr))}}
</style>

<div class="pv">
    <div class="crumb">
        <a href="{{ url('/') }}">Home</a> / <a href="{{ route('products.index') }}">Products</a> / {{ $product->name }}
    </div>

    <div class="box main">
        <div class="photo">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                No image
            @endif
        </div>

        <div class="info">
            @if($product->category)
                <span class="tag">{{ $product->category->name }}</span>
            @endif
            @if($hasStock)
                <span class="tag {{ $soldOut ? 'no' : 'ok' }}">{{ $soldOut ? 'Out of stock' : 'In stock (' . $product->stock . ')' }}</span>
            @endif

            <h1>{{ $product->name }}</h1>
            @if($product->sku)
                <div class="back">SKU: {{ $product->sku }}</div>
            @endif
            <div class="price">Rs. {{ number_format((float) $product->price) }}</div>
            @if($product->description)
                <p class="desc">{{ $product->description }}</p>
            @endif

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <div class="qty">
                    <button type="button" aria-label="Kam karein" onclick="this.nextElementSibling.stepDown()" @disabled($soldOut)>−</button>
                    <input type="number" name="quantity" value="1" min="1" max="{{ $max }}" aria-label="Quantity" @disabled($soldOut)>
                    <button type="button" aria-label="Zyada karein" onclick="this.previousElementSibling.stepUp()" @disabled($soldOut)>+</button>
                </div>
                <button type="submit" class="add" @disabled($soldOut)>{{ $soldOut ? 'Out of stock' : 'Add to cart' }}</button>
            </form>
            <a href="{{ route('products.index') }}" class="back">← Back to products</a>
        </div>
    </div>

    @if(isset($relatedProducts) && $relatedProducts->count())
        <h2>Related products</h2>
        <div class="rel">
            @foreach($relatedProducts as $related)
                <a href="{{ route('products.show', $related->id) }}" class="box">
                    <div class="photo">
                        @if($related->image)
                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" loading="lazy">
                        @else
                            No image
                        @endif
                    </div>
                    <p>{{ $related->name }}</p>
                    <b>Rs. {{ number_format((float) $related->price) }}</b>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection