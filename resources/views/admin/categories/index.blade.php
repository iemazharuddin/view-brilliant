@extends('layouts.app')

@section('title', 'Categories')
@section('page_title', 'Categories')
@section('page_subtitle', 'Organize your store products into categories')

@push('styles')
<style>
  
      html{
        scrollbar-width:none;
    }

    /* Compact table */
    .ord td, .ord th { padding:10px 14px; }
    .ord th { font-size:11px; letter-spacing:.02em; text-transform:uppercase; }
    .ord td { font-size:12px; }
    .pill { display:inline-flex; align-items:center; gap:6px; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:700; }
    .act { display:grid; place-items:center; width:30px; height:30px; border-radius:9px; font-size:11px; color:var(--mut); transition:background .15s, color .15s; }
    .act:hover { background:var(--card); color:var(--c, #3d5afe); }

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
    use Illuminate\Support\Facades\Route;

    // Route "categories.*" ho ya "admin.categories.*", jo pehla mile wo use hoga.
    // Koi route na mile to standard resource URL (/categories/...) use hoga.
    $catUrl = function (string $action, $category = null) {
        foreach (['categories.', 'admin.categories.'] as $prefix) {
            if (Route::has($prefix . $action)) {
                return $category ? route($prefix . $action, $category) : route($prefix . $action);
            }
        }
        $base = url('/categories');
        return match ($action) {
            'create' => "$base/create",
            'edit'   => "$base/{$category->getRouteKey()}/edit",
            default  => "$base/" . $category?->getRouteKey(), // show, destroy
        };
    };

    $total = method_exists($categories, 'total') ? $categories->total() : $categories->count();
@endphp

@foreach (['success' => 'emerald', 'error' => 'red'] as $key => $tone)
    @if (session($key))
        <div class="rounded-xl border border-{{ $tone }}-500/30 bg-{{ $tone }}-500/10 px-3.5 py-2.5 text-xs font-medium text-{{ $tone }}-600 dark:text-{{ $tone }}-400">{{ session($key) }}</div>
    @endif
@endforeach

<div class="card overflow-hidden !rounded-2xl">
    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3.5">
        <div class="flex items-center gap-3">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 text-sm text-white shadow-md shadow-purple-500/30"><i class="fa-solid fa-shapes"></i></span>
            <div>
                <h2 class="text-sm font-extrabold leading-tight">All categories</h2>
                <p class="muted text-xs">{{ $total }} {{ \Illuminate\Support\Str::plural('category', $total) }} in your store</p>
            </div>
        </div>

        <a href="{{ $catUrl('create') }}" class="inline-flex h-9 items-center gap-2 rounded-[10px] bg-gradient-to-r from-brand-600 to-brand-500 px-4 text-xs font-bold text-white shadow-md shadow-brand-500/30 transition hover:brightness-110">
            <i class="fa-solid fa-plus text-[10px]"></i> Add category
        </a>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="ord min-w-full text-left">
            <thead style="background:var(--soft)">
                <tr class="muted font-bold">
                    <th>Category</th><th>Description</th><th>Products</th><th>Status</th><th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    @php
                        $active = match (true) {
                            isset($category->is_active) => (bool) $category->is_active,
                            isset($category->status)    => in_array($category->status, [1, '1', true, 'active'], true),
                            default                     => true,
                        };
                    @endphp
                    <tr class="border-t transition hover:bg-[var(--soft)]" style="border-color:var(--line)">
                        <td>
                            <div class="flex items-center gap-2.5">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg border" style="background:var(--soft);border-color:var(--line)"><i class="fa-solid fa-layer-group muted text-xs"></i></span>
                                <div class="min-w-0">
                                    <p class="truncate font-semibold leading-tight">{{ $category->name }}</p>
                                    <p class="muted truncate text-[11px]">{{ $category->slug ?? '' }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="muted max-w-xs"><span class="line-clamp-2">{{ $category->description ?: 'No description' }}</span></td>
                        <td class="font-bold">{{ $category->products_count ?? 0 }}</td>

                        <td>
                            <span class="pill {{ $active ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400' : 'bg-slate-500/15 text-slate-500' }}">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ $active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>

                        <td>
                            <div class="ml-auto flex w-fit items-center gap-0.5 rounded-xl border p-1" style="background:var(--soft);border-color:var(--line)">
                                <a href="{{ $catUrl('show', $category) }}" title="View" aria-label="View {{ $category->name }}" class="act"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ $catUrl('edit', $category) }}" title="Edit" aria-label="Edit {{ $category->name }}" class="act" style="--c:#f59e0b"><i class="fa-solid fa-pen"></i></a>
                                <form method="POST" action="{{ $catUrl('destroy', $category) }}" data-confirm-delete="“{{ $category->name }}” will be deleted permanently. This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="Delete" aria-label="Delete {{ $category->name }}" class="act" style="--c:#ef4444"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="border-t" style="border-color:var(--line)">
                        <td colspan="5" class="py-12 text-center">
                            <i class="fa-solid fa-shapes muted mb-2 block text-2xl"></i>
                            <p class="muted text-xs">No categories yet.</p>
                            <a href="{{ $catUrl('create') }}" class="mt-4 inline-flex h-9 items-center gap-2 rounded-[10px] bg-gradient-to-r from-brand-600 to-brand-500 px-4 text-xs font-bold text-white shadow-md shadow-brand-500/30"><i class="fa-solid fa-plus text-[10px]"></i> Create category</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if (method_exists($categories, 'links'))
    <div>{{ $categories->withQueryString()->links() }}</div>
@endif
@endsection