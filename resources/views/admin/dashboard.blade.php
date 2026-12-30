@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Welcome to your admin panel')

@push('styles')
<style>
    html{
        scrollbar-width:none;
    }
    .hero { position:relative; overflow:hidden; border-radius:24px; padding:32px; color:#fff;
        background:radial-gradient(60% 90% at 100% 0%, rgba(61,90,254,.55), transparent 60%),
                   radial-gradient(40% 70% at 0% 100%, rgba(25,211,162,.18), transparent 60%), #0b1020; }
    .hero::before { content:""; position:absolute; inset:0; opacity:.45; background-size:40px 40px;
        background-image:linear-gradient(rgba(255,255,255,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.05) 1px,transparent 1px);
        -webkit-mask-image:radial-gradient(70% 90% at 70% 40%,#000,transparent); mask-image:radial-gradient(70% 90% at 70% 40%,#000,transparent); }
    .hero > * { position:relative; }

    .seg { display:inline-flex; padding:3px; border-radius:999px; background:var(--soft); }
    .seg button { padding:6px 16px; border-radius:999px; font-size:11px; font-weight:700; color:var(--mut); transition:.2s; }
    .seg button.active { background:var(--card); color:#3d5afe; box-shadow:0 1px 6px rgba(15,23,51,.12); }
    .mini-stat { padding:12px 14px; border-radius:14px; background:var(--soft); }
    .mini-stat small { display:block; font-size:11px; font-weight:600; color:var(--mut); }
    .mini-stat b { display:block; margin-top:2px; font-size:17px; font-weight:800; }
    .mini-stat .up { color:#059669; } .mini-stat .down { color:#dc2626; }

    .chart-wrap { position:relative; }
    #actChart { display:block; width:100%; height:auto; touch-action:pan-y; }
    .grid-line { stroke:var(--grid); stroke-dasharray:3 5; }
    .axis-text { fill:var(--mut); font-size:11px; font-weight:600; }
    .act-line { stroke-dasharray:100; stroke-dashoffset:100; animation:draw 1.2s ease forwards; }
    .act-area { opacity:0; animation:fadein .9s .5s ease forwards; }
    @keyframes draw { to { stroke-dashoffset:0; } } @keyframes fadein { to { opacity:1; } }
    .hover-line { stroke:#3d5afe; stroke-width:1.5; stroke-dasharray:4 4; opacity:0; transition:opacity .15s; }
    .hover-dot { fill:var(--card); stroke:#3d5afe; stroke-width:3.5; opacity:0; transition:opacity .15s; }
    .chart-tip { position:absolute; pointer-events:none; opacity:0; transform:translate(-50%,-125%); background:#0b1020; color:#fff; padding:6px 12px; border-radius:10px; font-size:12px; font-weight:700; white-space:nowrap; box-shadow:0 10px 24px rgba(0,0,0,.3); transition:opacity .15s; z-index:5; }
    .chart-tip small { display:block; font-size:10px; font-weight:600; color:#94a3b8; }

    /* Category cards */
    .cat-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(170px, 1fr)); gap:16px; }
    .cat-card { display:flex; flex-direction:column; align-items:center; padding:22px 16px 16px; text-align:center; border-radius:24px; }
    .cat-card .chipi { width:60px; height:60px; font-size:22px; border-radius:20px; }
    .cat-name { margin-top:14px; width:100%; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; font-size:15px; font-weight:800; letter-spacing:-.01em; }
    .cat-count { display:inline-flex; align-items:center; gap:6px; margin-top:8px; padding:4px 12px; border-radius:999px; font-size:11px; font-weight:700; color:var(--a); background:color-mix(in srgb, var(--a) 12%, transparent); }
    .cat-actions { display:grid; grid-template-columns:repeat(3, 1fr); gap:6px; width:100%; margin-top:18px; padding-top:14px; border-top:1px dashed var(--line); }
    .cat-act { --c:var(--a); display:grid; place-items:center; width:100%; height:36px; border-radius:12px; font-size:13px; color:var(--mut); background:var(--soft); transition:background .2s, color .2s, transform .2s, box-shadow .2s; }
    .cat-act:hover { color:#fff; background:var(--c); transform:translateY(-2px); box-shadow:0 8px 16px -8px var(--c); }
    .cat-act.danger { --c:#ef4444; }

    .badge { display:inline-block; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:700; background:color-mix(in srgb, var(--b) 14%, transparent); color:var(--b); }

    @media (prefers-reduced-motion: reduce) { .act-line, .act-area { stroke-dashoffset:0; opacity:1; } }
    @media (max-width:639px) { .hero { padding:24px; } }
</style>
@endpush

@section('content')
@php
    // Layout ke variables child view mein nahi milte, isliye yahan define hain
    $user    = auth()->user();
    $initial = strtoupper(substr($user?->name ?? 'A', 0, 1));
    $profile = \Illuminate\Support\Facades\Route::has('profile.edit') ? route('profile.edit') : '#';
    $site    = url('/');

    // "admin.x" route ho to wo, warna "x", warna '#'
    $to = fn (string $name) => \Illuminate\Support\Facades\Route::has("admin.$name") ? route("admin.$name")
        : (\Illuminate\Support\Facades\Route::has($name) ? route($name) : '#');

    $products   = $to('products.index');
    $categories_url = $to('categories.index');
    $orders     = $to('orders.index');

    $palette = ['#3d5afe', '#8b5cf6', '#10b981', '#f59e0b', '#ec4899', '#06b6d4', '#ef4444', '#6366f1', '#14b8a6'];

    // [label, value, hint, icon, color, url]
    $kpis = [
        ['Products',        $stats['products'],                                   'Saved in your catalog', 'fa-box',           '#3d5afe', $products],
        ['Categories',      $stats['categories'],                                 'Available categories',  'fa-layer-group',   '#8b5cf6', $categories_url],
        ['Orders',          $stats['orders'],                                     'Orders received',       'fa-receipt',       '#10b981', $orders],
        ['Pending orders',  $stats['pending_orders'],                             'Awaiting processing',   'fa-clock',         '#f59e0b', $orders],
        ['Active products', $stats['active_products'],                            'Available for sale',    'fa-box-open',      '#ec4899', $products],
        ['Total sales',     'Rs ' . number_format((float) $stats['sales'], 2),    'Completed orders',      'fa-sack-dollar',   '#06b6d4', $orders],
    ];

    $statusColors = ['pending' => '#f59e0b', 'processing' => '#3d5afe', 'completed' => '#10b981', 'cancelled' => '#ef4444'];

    // Controller se $chart pass karein: ['week' => ['labels'=>[], 'values'=>[]], 'month' => [...]]
    $chart ??= [
        'week'  => ['labels' => ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'], 'values' => [32,45,38,62,55,78,91]],
        'month' => ['labels' => ['W1','W2','W3','W4','W5','W6','W7','W8'],   'values' => [120,168,145,210,198,260,244,310]],
    ];
@endphp

@foreach (['success' => 'emerald', 'error' => 'red'] as $key => $tone)
    @if (session($key))
        <div class="rounded-xl border border-{{ $tone }}-500/30 bg-{{ $tone }}-500/10 px-4 py-3 text-sm font-medium text-{{ $tone }}-600 dark:text-{{ $tone }}-400">{{ session($key) }}</div>
    @endif
@endforeach

{{-- Welcome --}}
<section class="hero">
    <p class="text-sm font-semibold text-blue-200">Admin overview</p>
    <h1 class="mt-2 text-2xl font-extrabold leading-tight sm:text-3xl">Welcome back, {{ $user?->name ?? 'Admin' }}</h1>
    <p class="mt-2 max-w-xl text-sm leading-6 text-slate-300">Here is what is happening in your View Brilliant store today.</p>
    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ $to('products.create') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-bold text-brand-900 transition hover:bg-blue-50"><i class="fa-solid fa-plus text-xs"></i> Add product</a>
        <a href="{{ $to('categories.create') }}" class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-6 py-3 text-sm font-bold transition hover:bg-white/15">Create category</a>
        <a href="{{ $site }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-6 py-3 text-sm font-bold transition hover:bg-white/15">Visit website <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i></a>
    </div>
</section>

{{-- KPIs (ek hi jagah, pehle 2 baar the) --}}
<section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ($kpis as [$label, $value, $hint, $icon, $color, $url])
        <a href="{{ $url }}" class="card card-link kpi flex items-center justify-between gap-4 p-5" style="--a:{{ $color }}">
            <span class="go"><i class="fa-solid fa-arrow-right"></i></span>
            <div class="min-w-0">
                <p class="muted text-xs font-semibold">{{ $label }}</p>
                <p class="mt-2 truncate text-2xl font-extrabold">{{ $value }}</p>
                <p class="muted mt-1 text-xs">{{ $hint }}</p>
            </div>
            <span class="chipi h-12 w-12 text-lg"><i class="fa-solid {{ $icon }}"></i></span>
        </a>
    @endforeach
</section>

{{-- Categories --}}
<section>
    <div class="mb-3 flex items-center justify-between gap-3">
        <h2 class="sec-title">Categories</h2>
        <div class="flex items-center gap-3">
            <a href="{{ $categories_url }}" class="text-xs font-bold text-brand-500 hover:underline">View all</a>
            <a href="{{ $to('categories.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-600"><i class="fa-solid fa-plus"></i> Create category</a>
        </div>
    </div>

    @forelse ($categories as $category)
        @if ($loop->first) <div class="cat-grid"> @endif
        <article class="card card-link cat-card" style="--a:{{ $palette[$loop->index % count($palette)] }}">
            <a href="{{ route('admin.categories.show', $category) }}" class="flex w-full flex-col items-center">
                <span class="chipi"><i class="fa-solid fa-layer-group"></i></span>
                <h3 class="cat-name" title="{{ $category->name }}">{{ $category->name }}</h3>
                <span class="cat-count"><i class="fa-solid fa-cube text-[9px]"></i>{{ $category->products_count }} {{ \Illuminate\Support\Str::plural('item', $category->products_count) }}</span>
            </a>
            <div class="cat-actions">
                <a href="{{ route('admin.categories.show', $category) }}" title="View" aria-label="View {{ $category->name }}" class="cat-act"><i class="fa-solid fa-eye"></i></a>
                <a href="{{ route('admin.categories.edit', $category) }}" title="Edit" aria-label="Edit {{ $category->name }}" class="cat-act"><i class="fa-solid fa-pen"></i></a>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="contents" data-confirm-delete="Delete category “{{ $category->name }}”?">
                    @csrf @method('DELETE')
                    <button type="submit" title="Delete" aria-label="Delete {{ $category->name }}" class="cat-act danger"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>
        </article>
        @if ($loop->last) </div> @endif
    @empty
        <p class="card muted p-5 text-sm">No categories saved yet.</p>
    @endforelse
</section>

{{-- Chart + account --}}
<section class="grid grid-cols-1 gap-5 xl:grid-cols-[1.45fr_1fr]">
    <article class="card p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div><h2 class="sec-title">Activity overview</h2><p class="muted mt-1 text-xs">Hover or tap the chart for details</p></div>
            <div class="seg" id="rangeSwitch"><button type="button" data-r="week" class="active">Week</button><button type="button" data-r="month">8 weeks</button></div>
        </div>
        <div class="mt-5 grid grid-cols-3 gap-3">
            <div class="mini-stat"><small>Total</small><b id="stTotal">—</b></div>
            <div class="mini-stat"><small>Peak</small><b id="stPeak">—</b></div>
            <div class="mini-stat"><small>Growth</small><b id="stGrowth">—</b></div>
        </div>
        <div class="chart-wrap mt-5">
            <svg id="actChart" viewBox="0 0 700 250" role="img" aria-label="Activity chart"></svg>
            <div id="chartTip" class="chart-tip"></div>
        </div>
    </article>

    <article class="card p-5 sm:p-6">
        <div class="flex items-center justify-between gap-3">
            <div><h2 class="sec-title">Account</h2><p class="muted mt-1 text-xs">Your registered details</p></div>
            <a href="{{ $profile }}" class="btn-soft rounded-full px-4 py-2 text-xs font-bold">Edit profile</a>
        </div>
        <div class="mt-5 flex items-center gap-4 rounded-2xl p-4" style="background:var(--soft)">
            <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-brand-500 text-xl font-extrabold text-white">{{ $initial }}</span>
            <div class="min-w-0">
                <p class="truncate text-sm font-extrabold">{{ $user?->name ?? 'Admin' }}</p>
                <p class="muted truncate text-xs">{{ $user?->email ?? '—' }}</p>
            </div>
        </div>
        <dl class="mt-3 text-sm">
            <div class="flex items-center justify-between gap-3 py-3.5"><dt class="muted"><i class="fa-solid fa-calendar mr-2 w-4 text-center"></i>Member since</dt><dd class="font-bold">{{ $user?->created_at?->format('M Y') ?? '—' }}</dd></div>
        </dl>
    </article>
</section>

{{-- Recent orders --}}
<section class="card overflow-hidden">
    <div class="flex items-center justify-between gap-3 px-5 py-4">
        <div><h2 class="sec-title">Recent orders</h2><p class="muted mt-1 text-xs">Latest customer orders</p></div>
        <a href="{{ $orders }}" class="text-xs font-bold text-brand-500 hover:underline">View all</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead style="background:var(--soft)">
                <tr class="muted text-xs font-bold">
                    <th class="px-5 py-3">Order</th><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Date</th>
                    <th class="px-5 py-3">Items</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders ?? [] as $order)
                    <tr class="border-t transition hover:bg-[var(--soft)]" style="border-color:var(--line)">
                        <td class="px-5 py-4 font-bold">#{{ $order->id }}</td>
                        <td class="px-5 py-4">
                            <p class="font-semibold">{{ $order->user->name ?? $order->customer_name ?? 'Guest' }}</p>
                            <p class="muted text-xs">{{ $order->user->email ?? $order->email ?? '' }}</p>
                        </td>
                        <td class="muted whitespace-nowrap px-5 py-4">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-4">{{ $order->items_count ?? $order->items->count() }}</td>
                        <td class="whitespace-nowrap px-5 py-4 font-bold">Rs {{ number_format((float) $order->total_amount, 2) }}</td>
                        <td class="px-5 py-4"><span class="badge" style="--b:{{ $statusColors[$order->status] ?? '#64748b' }}">{{ ucfirst($order->status) }}</span></td>
                        <td class="px-5 py-4 text-right"><a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-bold text-brand-500 hover:underline">Open</a></td>
                    </tr>
                @empty
                    <tr class="border-t" style="border-color:var(--line)"><td colspan="7" class="muted px-5 py-10 text-center">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
(() => {
    const svg = document.getElementById('actChart'), tip = document.getElementById('chartTip');
    if (!svg) return;
    const NS = 'http://www.w3.org/2000/svg', data = @json($chart);
    const W = 700, H = 250, L = 40, R = 18, T = 18, B = 30;
    const $ = id => document.getElementById(id);
    const el = (name, attrs = {}, parent = svg) => {
        const e = document.createElementNS(NS, name);
        Object.entries(attrs).forEach(([k, v]) => e.setAttribute(k, v));
        parent.appendChild(e);
        return e;
    };
    const text = (attrs, str) => { el('text', attrs).textContent = str; };

    function render(key) {
        const { labels, values } = data[key], n = values.length;
        const max = Math.ceil(Math.max(...values, 1) / 20) * 20 + 20;
        const x = i => L + (i * (W - L - R)) / Math.max(n - 1, 1);
        const y = v => T + (1 - v / max) * (H - T - B);
        svg.innerHTML = '';

        const grad = el('linearGradient', { id: 'gArea', x1: 0, x2: 0, y1: 0, y2: 1 }, el('defs'));
        el('stop', { offset: '0%',   'stop-color': '#3d5afe', 'stop-opacity': '.3' }, grad);
        el('stop', { offset: '100%', 'stop-color': '#3d5afe', 'stop-opacity': '0' }, grad);

        for (let g = 0; g <= 4; g++) {
            const v = (max / 4) * g;
            el('line', { x1: L, x2: W - R, y1: y(v), y2: y(v), class: 'grid-line' });
            text({ x: L - 8, y: y(v) + 4, 'text-anchor': 'end', class: 'axis-text' }, Math.round(v));
        }
        labels.forEach((label, i) => text({ x: x(i), y: H - 8, 'text-anchor': 'middle', class: 'axis-text' }, label));

        let d = `M${x(0)} ${y(values[0])}`;
        for (let i = 1; i < n; i++) {
            const mid = (x(i - 1) + x(i)) / 2;
            d += ` C${mid} ${y(values[i - 1])} ${mid} ${y(values[i])} ${x(i)} ${y(values[i])}`;
        }
        el('path', { d: `${d} L${x(n - 1)} ${y(0)} L${x(0)} ${y(0)} Z`, fill: 'url(#gArea)', class: 'act-area' });
        el('path', { d, fill: 'none', stroke: '#3d5afe', 'stroke-width': 3.5, 'stroke-linecap': 'round', pathLength: 100, class: 'act-line' });

        const line = el('line', { y1: T, y2: H - B, class: 'hover-line' });
        const dot  = el('circle', { r: 6, class: 'hover-dot' });
        const show = i => {
            const px = x(i), py = y(values[i]), box = svg.getBoundingClientRect();
            line.setAttribute('x1', px); line.setAttribute('x2', px);
            dot.setAttribute('cx', px);  dot.setAttribute('cy', py);
            line.style.opacity = dot.style.opacity = tip.style.opacity = 1;
            tip.innerHTML = `<small>${labels[i]}</small>${values[i]} activities`;
            tip.style.left = (px / W) * box.width + 'px';
            tip.style.top  = (py / H) * box.height + 'px';
        };
        const hide = () => { line.style.opacity = dot.style.opacity = tip.style.opacity = 0; };
        const move = e => {
            const box = svg.getBoundingClientRect(), px = ((e.clientX - box.left) / box.width) * W;
            show(Math.max(0, Math.min(n - 1, Math.round(((px - L) / (W - L - R)) * (n - 1)))));
        };
        svg.onpointermove = svg.onpointerdown = move;
        svg.onpointerleave = hide;

        const peak = values.indexOf(Math.max(...values));
        const growth = values[0] ? ((values[n - 1] - values[0]) / values[0]) * 100 : 0;
        $('stTotal').textContent = values.reduce((a, b) => a + b, 0).toLocaleString();
        $('stPeak').textContent = `${values[peak]} on ${labels[peak]}`;
        $('stGrowth').textContent = `${growth >= 0 ? '+' : '-'}${Math.abs(growth).toFixed(0)}%`;
        $('stGrowth').className = growth >= 0 ? 'up' : 'down';
    }

    const buttons = document.querySelectorAll('#rangeSwitch button');
    buttons.forEach(btn => btn.addEventListener('click', () => {
        buttons.forEach(b => b.classList.toggle('active', b === btn));
        render(btn.dataset.r);
    }));
    render('week');
})();
</script>
@endpush