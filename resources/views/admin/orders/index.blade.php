@extends('layouts.app')

@section('title', 'Orders')
@section('page_title', 'Orders')
@section('page_subtitle', 'Manage your customer orders')

@push('styles')
<style>
      html{
        scrollbar-width:none;
    }

    /* Compact table */
    .ord td, .ord th { padding:10px 14px; }
    .ord th { font-size:11px; letter-spacing:.02em; text-transform:uppercase; }
    .ord td { font-size:12px; }
    .field { height:36px; border-radius:10px; border:1px solid var(--line); background:var(--card); padding:0 12px; font-size:12px; color:var(--txt); }
    .field::placeholder { color:var(--mut); }
    .field:focus { outline:2px solid #3d5afe; outline-offset:1px; }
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
    $badge = [
        'pending'    => 'bg-amber-500/15 text-amber-600 dark:text-amber-400',
        'confirmed'  => 'bg-cyan-500/15 text-cyan-600 dark:text-cyan-400',
        'processing' => 'bg-blue-500/15 text-blue-600 dark:text-blue-400',
        'shipped'    => 'bg-purple-500/15 text-purple-600 dark:text-purple-400',
        'completed'  => 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400',
        'cancelled'  => 'bg-red-500/15 text-red-600 dark:text-red-400',
    ];
    $total = method_exists($orders, 'total') ? $orders->total() : $orders->count();
@endphp

@if (session('success'))
    <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-2.5 text-xs font-medium text-emerald-600 dark:text-emerald-400">{{ session('success') }}</div>
@endif

<div class="card overflow-hidden !rounded-2xl">
    {{-- Header + filters --}}
    <div class="flex flex-col gap-3 px-4 py-3.5 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-center gap-3">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 text-sm text-white shadow-md shadow-purple-500/30"><i class="fa-solid fa-bag-shopping"></i></span>
            <div>
                <h2 class="text-sm font-extrabold leading-tight">All orders</h2>
                <p class="muted text-xs">{{ $total }} {{ \Illuminate\Support\Str::plural('order', $total) }} in your store</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-center gap-2">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[10px] muted"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Order # or customer" class="field w-44 pl-8 sm:w-52">
            </div>
            <select name="status" class="field">
                <option value="">All statuses</option>
                @foreach (array_keys($badge) as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button type="submit" class="h-9 rounded-[10px] bg-gradient-to-r from-brand-600 to-brand-500 px-4 text-xs font-bold text-white shadow-md shadow-brand-500/30 transition hover:brightness-110">Filter</button>
            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.orders.index') }}" class="muted text-xs font-bold hover:text-brand-500">Reset</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="ord min-w-full text-left">
            <thead style="background:var(--soft)">
                <tr class="muted font-bold">
                    <th>Order</th><th>Customer</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    @php $name = $order->user->name ?? $order->customer_name ?? 'Guest'; @endphp
                    <tr class="border-t transition hover:bg-[var(--soft)]" style="border-color:var(--line)">
                        <td class="font-bold">#{{ $order->id }}</td>

                        <td>
                            <div class="flex items-center gap-2.5">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg border text-xs font-bold" style="background:var(--soft);border-color:var(--line)">{{ strtoupper(substr($name, 0, 1)) }}</span>
                                <div class="min-w-0">
                                    <p class="truncate font-semibold leading-tight">{{ $name }}</p>
                                    <p class="muted truncate text-[11px]">{{ $order->user->email ?? $order->email ?? '' }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="muted whitespace-nowrap">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                        <td class="font-semibold">{{ $order->items_count ?? $order->items->count() }}</td>
                        <td class="whitespace-nowrap font-bold">Rs {{ number_format($order->total_amount, 2) }}</td>

                        <td>
                            <span class="pill {{ $badge[$order->status] ?? 'bg-slate-500/15 text-slate-500' }}">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td>
                            <div class="ml-auto flex w-fit items-center gap-0.5 rounded-xl border p-1" style="background:var(--soft);border-color:var(--line)">
                                <a href="{{ route('admin.orders.show', $order) }}" title="View" aria-label="View order #{{ $order->id }}" class="act"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('admin.orders.edit', $order) }}" title="Edit" aria-label="Edit order #{{ $order->id }}" class="act" style="--c:#f59e0b"><i class="fa-solid fa-pen"></i></a>

                                @if ($order->status === 'pending')
                                    <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="confirmed">
                                        <button type="submit" class="h-[30px] rounded-[9px] bg-emerald-500 px-2.5 text-[10px] font-bold text-white transition hover:bg-emerald-600">Accept</button>
                                    </form>
                                @endif

                                @if (Route::has('admin.orders.destroy'))
                                    <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" data-confirm-delete="Order #{{ $order->id }} will be deleted permanently. This cannot be undone.">
                                        @csrf @method('DELETE')
                                        <button type="submit" title="Delete" aria-label="Delete order #{{ $order->id }}" class="act" style="--c:#ef4444"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="border-t" style="border-color:var(--line)">
                        <td colspan="7" class="muted py-12 text-center text-xs">
                            <i class="fa-solid fa-inbox mb-2 block text-2xl"></i>No orders found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if (method_exists($orders, 'links'))
    <div>{{ $orders->withQueryString()->links() }}</div>
@endif
@endsection