@extends('layouts.app')

@section('title', 'Products Management')
@section('page_title', 'Products Management')
@section('page_subtitle', 'Manage your store products, prices and inventory.')

@push('styles')
<style>
  

      html{
        scrollbar-width:none;
    }

    /* Compact table */
    .ord td, .ord th { padding:10px 14px; }
    .ord th { font-size:11px; letter-spacing:.02em; text-transform:uppercase; }
    .ord td { font-size:12px; }
    .pill { display:inline-flex; align-items:center; gap:6px; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:700; white-space:nowrap; color:var(--p); background:color-mix(in srgb, var(--p) 14%, transparent); }
    .pill::before { content:""; width:5px; height:5px; border-radius:50%; background:currentColor; }
    .act { display:grid; place-items:center; width:30px; height:30px; border-radius:9px; font-size:11px; color:var(--mut); transition:background .15s, color .15s; }
    .act:hover { background:var(--card); color:var(--c, #3d5afe); }
    .thumb { width:34px; height:34px; flex:none; border-radius:10px; border:1px solid var(--line); object-fit:cover; }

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
@if (session('success'))
    <div class="flex items-center gap-2.5 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-2.5 text-xs font-medium text-emerald-600 dark:text-emerald-400">
        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
    </div>
@endif

<div class="card overflow-hidden !rounded-2xl">
    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3.5">
        <div class="flex items-center gap-3">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 text-sm text-white shadow-md shadow-purple-500/30"><i class="fa-solid fa-box"></i></span>
            <div>
                <h2 class="text-sm font-extrabold leading-tight">All products</h2>
                <p class="muted text-xs">{{ $products->total() }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }} in your store</p>
            </div>
        </div>

        <a href="{{ route('admin.products.create') }}" class="inline-flex h-9 items-center gap-2 rounded-[10px] bg-gradient-to-r from-brand-600 to-brand-500 px-4 text-xs font-bold text-white shadow-md shadow-brand-500/30 transition hover:brightness-110">
            <i class="fa-solid fa-plus text-[10px]"></i> Add product
        </a>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="ord w-full min-w-[760px] text-left">
            <thead style="background:var(--soft)">
                <tr class="muted font-bold">
                    <th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    @php
                        $stock = (int) $product->stock;
                        [$stockLabel, $stockColor] = match (true) {
                            $stock <= 0 => ['Out of stock',         '#dc2626'],
                            $stock <= 5 => ["$stock left",          '#d97706'],
                            default     => ["$stock in stock",      '#059669'],
                        };
                    @endphp
                    <tr class="border-t transition hover:bg-[var(--soft)]" style="border-color:var(--line)">
                        <td>
                            <div class="flex items-center gap-2.5">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy" class="thumb">
                                @else
                                    <span class="thumb muted grid place-items-center text-sm" style="background:var(--soft)"><i class="fa-solid fa-box"></i></span>
                                @endif
                                <div class="min-w-0">
                                    <p class="max-w-[240px] truncate font-semibold leading-tight">{{ $product->name }}</p>
                                    <p class="muted text-[11px]">SKU: {{ $product->sku ?: 'N/A' }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="muted font-medium">{{ $product->category->name ?? 'No category' }}</td>
                        <td class="whitespace-nowrap font-bold">Rs. {{ number_format((float) $product->price, 2) }}</td>
                        <td><span class="pill" style="--p:{{ $stockColor }}">{{ $stockLabel }}</span></td>
                        <td><span class="pill" style="--p:{{ $product->is_active ? '#059669' : '#dc2626' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span></td>

                        <td>
                            <div class="ml-auto flex w-fit items-center gap-0.5 rounded-xl border p-1" style="background:var(--soft);border-color:var(--line)">
                                <a href="{{ route('admin.products.show', $product->id) }}" title="View" aria-label="View {{ $product->name }}" class="act"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('admin.products.edit', $product->id) }}" title="Edit" aria-label="Edit {{ $product->name }}" class="act" style="--c:#f59e0b"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" data-confirm-delete="“{{ $product->name }}” will be deleted permanently. This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="Delete" aria-label="Delete {{ $product->name }}" class="act" style="--c:#ef4444"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="border-t" style="border-color:var(--line)">
                        <td colspan="6" class="py-12 text-center">
                            <i class="fa-solid fa-box-open muted mb-2 block text-2xl"></i>
                            <p class="muted text-xs">No products found. Add your first product to get started.</p>
                            <a href="{{ route('admin.products.create') }}" class="mt-4 inline-flex h-9 items-center gap-2 rounded-[10px] bg-gradient-to-r from-brand-600 to-brand-500 px-4 text-xs font-bold text-white shadow-md shadow-brand-500/30"><i class="fa-solid fa-plus text-[10px]"></i> Add product</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($products->hasPages())
        <div class="border-t px-4 py-3" style="border-color:var(--line)">{{ $products->links() }}</div>
    @endif
</div>
@endsection