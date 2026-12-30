@extends('layouts.app')

@section('title', $category->name)
@section('page_title', 'Category Details')
@section('page_subtitle', 'View category and its products')

@push('styles')
<style>
       html{
        scrollbar-width:none;
    }
    .pill { display:inline-flex; align-items:center; gap:6px; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:700; color:var(--p); background:color-mix(in srgb, var(--p) 14%, transparent); }
    .pill::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .tile { border-radius:14px; background:var(--soft); padding:10px 12px; }
    .tile small { display:block; font-size:10px; font-weight:700; letter-spacing:.03em; text-transform:uppercase; color:var(--mut); }
    .tile b { display:block; margin-top:3px; font-size:15px; font-weight:800; }
    .items td, .items th { padding:10px 14px; font-size:12px; }
    .items th { font-size:11px; letter-spacing:.02em; text-transform:uppercase; }
    .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; height:36px; padding:0 16px; border-radius:10px; font-size:12px; font-weight:700; transition:transform .15s, filter .15s; }
    .btn:hover { transform:translateY(-1px); }
    .btn-primary { color:#fff; background:linear-gradient(135deg,#3d5afe,#6d5dfc); box-shadow:0 10px 20px -8px rgba(61,90,254,.7); }
    .btn-primary:hover { filter:brightness(1.08); }
</style>
@endpush

@section('content')
@php
    use Illuminate\Support\Facades\Route;

    // Route "categories.*" ho ya "admin.categories.*", jo pehla mile
    $catRoute = function (string $action, $model = null) {
        foreach (['categories.', 'admin.categories.'] as $prefix) {
            if (Route::has($prefix . $action)) {
                return $model ? route($prefix . $action, $model) : route($prefix . $action);
            }
        }
        return url('/categories' . ($model ? '/' . $model->getRouteKey() . ($action === 'edit' ? '/edit' : '') : ''));
    };

    $active = match (true) {
        isset($category->is_active) => (bool) $category->is_active,
        isset($category->status)    => in_array($category->status, [1, '1', true, 'active'], true),
        default                     => true,
    };
    $products = $category->products;
    $inStock  = $products->where('stock', '>', 0)->count();
@endphp

<div class="mx-auto max-w-5xl space-y-4">

    {{-- Actions --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ $catRoute('index') }}" class="btn btn-soft"><i class="fa-solid fa-arrow-left text-[10px]"></i> Back to categories</a>
        <a href="{{ $catRoute('edit', $category) }}" class="btn btn-primary"><i class="fa-solid fa-pen text-[10px]"></i> Edit category</a>
    </div>

    {{-- Overview --}}
    <article class="card !rounded-2xl p-5">
        <div class="flex flex-wrap items-start gap-4">
            <span class="chipi h-14 w-14 text-xl" style="--a:#8b5cf6"><i class="fa-solid fa-layer-group"></i></span>

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-extrabold tracking-tight">{{ $category->name }}</h2>
                    <span class="pill" style="--p:{{ $active ? '#059669' : '#64748b' }}">{{ $active ? 'Active' : 'Inactive' }}</span>
                </div>
                @if ($category->slug)
                    <p class="muted mt-0.5 text-xs">/{{ $category->slug }}</p>
                @endif
                <p class="muted mt-3 max-w-2xl text-xs leading-6">{{ $category->description ?: 'No description available for this category.' }}</p>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
            <div class="tile"><small>Products</small><b>{{ $products->count() }}</b></div>
            <div class="tile"><small>In stock</small><b>{{ $inStock }}</b></div>
            <div class="tile"><small>Created</small><b class="text-xs">{{ $category->created_at?->format('d M Y') ?? '—' }}</b></div>
            <div class="tile"><small>Updated</small><b class="text-xs">{{ $category->updated_at?->format('d M Y') ?? '—' }}</b></div>
        </div>
    </article>

    {{-- Products --}}
    <section class="card overflow-hidden !rounded-2xl">
        <div class="flex items-center justify-between px-5 py-3.5">
            <h2 class="text-sm font-extrabold">Products in this category <span class="muted font-semibold">({{ $products->count() }})</span></h2>
            @if (Route::has('admin.products.create'))
                <a href="{{ route('admin.products.create') }}" class="text-xs font-bold text-brand-500 hover:underline"><i class="fa-solid fa-plus mr-1 text-[10px]"></i>Add product</a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="items min-w-full text-left">
                <thead style="background:var(--soft)">
                    <tr class="muted font-bold">
                        <th>Product</th><th>Price</th><th>Stock</th><th>Status</th><th class="text-right">View</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        @php $stock = (int) $product->stock; @endphp
                        <tr class="border-t transition hover:bg-[var(--soft)]" style="border-color:var(--line)">
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/64x64?text=-' }}" alt="" loading="lazy"
                                         class="h-9 w-9 shrink-0 rounded-lg border object-cover" style="border-color:var(--line)">
                                    <p class="truncate font-semibold">{{ $product->name }}</p>
                                </div>
                            </td>
                            <td class="whitespace-nowrap font-bold">Rs {{ number_format((float) $product->price, 2) }}</td>
                            <td><span class="pill" style="--p:{{ $stock <= 0 ? '#dc2626' : ($stock <= 5 ? '#d97706' : '#059669') }}">{{ $stock }}</span></td>
                            <td><span class="pill" style="--p:{{ $product->is_active ? '#059669' : '#64748b' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="text-right">
                                @if (Route::has('admin.products.show'))
                                    <a href="{{ route('admin.products.show', $product->id) }}" class="btn-soft inline-grid h-8 w-8 place-items-center rounded-lg text-xs" aria-label="View {{ $product->name }}"><i class="fa-solid fa-eye"></i></a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="border-t" style="border-color:var(--line)">
                            <td colspan="5" class="muted py-10 text-center text-xs">
                                <i class="fa-solid fa-box-open mb-2 block text-2xl"></i>No products in this category yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection