@extends('layouts.app')

@section('title', 'Product Details')
@section('page_title', 'Product Details')
@section('page_subtitle', 'View complete product information.')

@section('content')
<style>
      html{
        scrollbar-width:none;
    }
</style>
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('admin.products.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
            ← Back to Products
        </a>

        <a href="{{ route('admin.products.edit', $product->id) }}"
           class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
            Edit Product
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">{{ $product->name }}</h2>
                        <p class="mt-1 text-sm text-slate-500">Product information and description</p>
                    </div>

                    @if($product->is_active)
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Active</span>
                    @else
                        <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">Inactive</span>
                    @endif
                </div>
            </div>

            <div class="p-5 sm:p-6">
                @if($product->image)
                    <div class="mb-6 overflow-hidden rounded-xl bg-slate-50">
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="max-h-[420px] w-full object-contain"
                        >
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Price</p>
                        <p class="mt-1 text-xl font-extrabold text-slate-900">
                            Rs. {{ number_format((float) $product->price, 2) }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Stock</p>
                        <p class="mt-1 text-xl font-extrabold text-slate-900">{{ $product->stock ?? 0 }}</p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">SKU</p>
                        <p class="mt-1 font-bold text-slate-900">{{ $product->sku ?: 'Not set' }}</p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Category</p>
                        <p class="mt-1 font-bold text-slate-900">{{ $product->category->name ?? 'Uncategorized' }}</p>
                    </div>
                </div>

                <div class="mt-6">
                    <h3 class="text-sm font-bold text-slate-900">Description</h3>
                    <div class="mt-2 rounded-xl border border-slate-100 bg-white p-4 text-sm leading-7 text-slate-600">
                        {!! nl2br(e($product->description ?: 'No description has been added.')) !!}
                    </div>
                </div>
            </div>
        </section>

        <aside class="space-y-6">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="font-bold text-slate-900">Record details</h3>
                <dl class="mt-4 space-y-4 text-sm">
                    <div>
                        <dt class="text-slate-500">Product ID</dt>
                        <dd class="mt-1 font-semibold text-slate-900">#{{ $product->id }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Created</dt>
                        <dd class="mt-1 font-semibold text-slate-900">
                            {{ $product->created_at?->format('d M Y, h:i A') ?? '—' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Last updated</dt>
                        <dd class="mt-1 font-semibold text-slate-900">
                            {{ $product->updated_at?->format('d M Y, h:i A') ?? '—' }}
                        </dd>
                    </div>
                </dl>
            </section>

            @if(isset($relatedProducts) && $relatedProducts->isNotEmpty())
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="font-bold text-slate-900">Related products</h3>
                    <div class="mt-4 space-y-3">
                        @foreach($relatedProducts as $relatedProduct)
                            <a href="{{ route('admin.products.show', $relatedProduct->id) }}"
                               class="flex items-center gap-3 rounded-xl p-2 transition hover:bg-slate-50">
                                @if($relatedProduct->image)
                                    <img src="{{ asset('storage/' . $relatedProduct->image) }}"
                                         alt="{{ $relatedProduct->name }}"
                                         class="h-12 w-12 rounded-lg bg-slate-100 object-cover">
                                @else
                                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-slate-100 text-slate-400">📦</div>
                                @endif
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-800">{{ $relatedProduct->name }}</p>
                                    <p class="text-xs text-slate-500">Rs. {{ number_format((float) $relatedProduct->price, 2) }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </aside>
    </div>
</div>
@endsection
