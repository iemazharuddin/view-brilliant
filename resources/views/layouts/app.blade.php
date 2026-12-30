<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1020">
    <title>@yield('title', 'Dashboard') | View Brilliant</title>
    <script>try{if(localStorage.getItem("vbTheme")==="dark")document.documentElement.classList.add("dark");}catch(e){}</script>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: {
            fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
            colors: { brand: { 50:'#eef2ff', 500:'#3d5afe', 600:'#2f49e0', 700:'#2539b8', 900:'#0f1733' } }
        } } };
    </script>
    <style>
        /* Sirf wo cheezein jo Tailwind se nahi hoti (theme variables, scrollbar, child pages ki classes) */
        :root { --bg:#f4f6fb; --card:#ffffff; --line:#e6e9f2; --txt:#0f1733; --mut:#64748b; --soft:#f1f4fa; --grid:#e2e8f0; }
        html.dark { --bg:#0a0f1e; --card:#111830; --line:#1f2a47; --txt:#eef2ff; --mut:#93a0bd; --soft:#172041; --grid:#1f2a47; }
        html, body { overflow-x:clip; }
        body { background:var(--bg); color:var(--txt); }
        :focus-visible { outline:2px solid #3d5afe; outline-offset:2px; }

        /* Sidebar scrollbar + fade */
        .side-scroll { scrollbar-width:thin; scrollbar-color:rgba(255,255,255,.28) transparent; }
        .side-scroll::-webkit-scrollbar { width:6px; }
        .side-scroll::-webkit-scrollbar-track { background:transparent; }
        .side-scroll::-webkit-scrollbar-thumb { background:rgba(255,255,255,.2); border-radius:999px; }
        .side-scroll::-webkit-scrollbar-thumb:hover { background:rgba(255,255,255,.4); }
        .side-wrap::before, .side-wrap::after { content:""; position:absolute; left:0; right:0; height:24px; z-index:2; pointer-events:none; opacity:0; transition:opacity .2s; }
        .side-wrap::before { top:0; background:linear-gradient(180deg,#0b1128,transparent); }
        .side-wrap::after { bottom:0; background:linear-gradient(0deg,#0a0f22,transparent); }
        .side-wrap.fade-top::before, .side-wrap.fade-bottom::after { opacity:1; }

        /* Child pages (dashboard, products, etc.) ye classes use karte hain - isliye rakhi hain */
        .card { position:relative; background:var(--card); border:1px solid var(--line); border-radius:22px; box-shadow:0 1px 2px rgba(15,23,51,.04), 0 12px 28px -18px rgba(15,23,51,.18); }
        html.dark .card { box-shadow:0 12px 28px -18px rgba(0,0,0,.6); }
        .card-link, .kpi { overflow:hidden; transition:transform .25s ease, border-color .25s ease, box-shadow .25s ease; }
        .card-link:hover, .kpi:hover { transform:translateY(-4px); border-color:color-mix(in srgb, var(--a,#3d5afe) 55%, var(--line)); box-shadow:0 22px 36px -20px var(--a,#3d5afe); }
        .card-link::before, .kpi::before { content:""; position:absolute; right:-36px; top:-36px; width:120px; height:120px; border-radius:50%; background:radial-gradient(circle, var(--a,#3d5afe), transparent 70%); opacity:.12; transition:opacity .3s, transform .3s; pointer-events:none; }
        .card-link:hover::before, .kpi:hover::before { opacity:.28; transform:scale(1.25); }
        .card-link::after, .kpi::after { content:""; position:absolute; left:0; right:0; bottom:0; height:3px; background:linear-gradient(90deg, var(--a,#3d5afe), color-mix(in srgb, var(--a,#3d5afe) 45%, #fff)); transform:scaleX(0); transform-origin:left; transition:transform .3s ease; }
        .card-link:hover::after, .kpi:hover::after { transform:scaleX(1); }
        .card > * { position:relative; }
        .chipi { display:grid; place-items:center; flex:none; border-radius:14px; color:#fff; background:linear-gradient(145deg, var(--a,#3d5afe), color-mix(in srgb, var(--a,#3d5afe) 70%, #000)); box-shadow:0 8px 16px -8px var(--a,#3d5afe); transition:transform .25s ease; }
        .card-link:hover .chipi, .kpi:hover .chipi { transform:scale(1.08) rotate(-4deg); }
        .go { position:absolute !important; right:14px; top:14px; display:grid; place-items:center; width:26px; height:26px; border-radius:50%; font-size:10px; color:var(--a); background:color-mix(in srgb, var(--a) 12%, transparent); opacity:0; transform:translate(-4px,4px); transition:opacity .25s, transform .25s; }
        .card-link:hover .go { opacity:1; transform:none; }
        .muted { color:var(--mut); }
        .btn-soft { border:1px solid var(--line); background:var(--card); color:var(--txt); transition:background .15s, border-color .15s; }
        .btn-soft:hover { background:var(--soft); border-color:#3d5afe; }
        .sec-title { font-size:15px; font-weight:800; letter-spacing:-.01em; }

        @media (prefers-reduced-motion: reduce) { * { animation:none !important; transition:none !important; scroll-behavior:auto !important; } }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen font-sans antialiased">
@php
    $user = auth()->user();
    $profileUrl = \Illuminate\Support\Facades\Route::has('profile.edit') ? route('profile.edit') : '#';
    $websiteUrl = url('/');

    // [label, icon, [possible route names - pehla jo maujood ho wo use hoga], icon color]
    $menu = [
        ['Dashboard',  'fa-chart-pie',     ['admin.dashboard', 'dashboard'],                '#3d5afe'],
        ['Orders',     'fa-receipt',       ['admin.orders.index', 'orders.index'],          '#8b5cf6'],
        ['Cart',       'fa-cart-shopping', ['cart.index', 'cart.show', 'cart'],             '#f59e0b'],
        ['Categories', 'fa-shapes',        ['admin.categories.index', 'categories.index'],  '#ec4899'],
        ['Products',   'fa-cube',          ['admin.products.index', 'products.index'],      '#10b981'],
    ];

    $navItems = collect($menu)->map(function ($item) {
        [$label, $icon, $routes, $color] = $item;
        $name = collect($routes)->first(fn ($r) => \Illuminate\Support\Facades\Route::has($r));
        if (! $name) { return null; }

        return [
            'label'  => $label,
            'icon'   => $icon,
            'color'  => $color,
            'href'   => route($name),
            'active' => request()->routeIs($name)
                || (\Illuminate\Support\Str::endsWith($name, '.index')
                    && request()->routeIs(\Illuminate\Support\Str::beforeLast($name, '.') . '.*')),
        ];
    })->filter();

    // Sidebar ke sab buttons/links ki ek jaisi styling (card nahi, flat rows)
    $row   = 'group/i relative flex w-full items-center gap-3 rounded-xl px-2 py-1.5 text-left text-[12.5px] font-semibold text-slate-300 transition hover:bg-white/10 hover:text-white group-[.collapsed]:justify-center group-[.collapsed]:px-0';
    $rowOn = 'bg-gradient-to-br from-brand-500 to-violet-500 !text-white shadow-lg shadow-brand-500/40 before:absolute before:-left-3 before:inset-y-[22%] before:w-1 before:rounded-r before:bg-white before:content-[\'\']';
    $tile  = 'grid h-[30px] w-[30px] flex-none place-items-center rounded-[10px] border text-xs transition duration-200 group-hover/i:scale-110 group-hover/i:-rotate-3';
    $label = 'truncate group-[.collapsed]:hidden';
@endphp

<div id="overlay" class="fixed inset-0 z-30 hidden bg-black/60 backdrop-blur-sm lg:hidden"></div>

<!-- ================= Sidebar ================= -->
<aside id="sidebar"
       class="group fixed inset-y-0 left-0 z-40 flex h-[100dvh] w-[248px] -translate-x-full flex-col border-r border-white/5 bg-gradient-to-b from-[#0d1330] to-[#090d1f] transition-[width,transform] duration-200 lg:translate-x-0 [&.collapsed]:w-[72px] [&.mobile-open]:translate-x-0">

    <!-- Brand -->
    <div class="flex h-16 shrink-0 items-center gap-2.5 px-4 group-[.collapsed]:justify-center group-[.collapsed]:px-0">
        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-violet-500 text-sm text-white shadow-lg shadow-brand-500/40"><i class="fa-solid fa-gem"></i></span>
        <div class="leading-tight group-[.collapsed]:hidden">
            <p class="text-[13px] font-extrabold text-white">View Brilliant</p>
            <p class="text-[10px] font-medium text-slate-400">Admin panel</p>
        </div>
    </div>

    <!-- Scroll area: sab buttons yahin -->
    <div id="sideWrap" class="side-wrap relative min-h-0 flex-1">
        <nav id="sideScroll" class="side-scroll flex h-full flex-col gap-0.5 overflow-y-auto overflow-x-hidden overscroll-contain scroll-smooth px-3 pb-3">

            <!-- Main menu -->
            <p class="px-3 pb-1.5 pt-4 text-[11px] font-bold tracking-wide text-slate-500 group-[.collapsed]:hidden">Menu</p>
            <div class="my-2 hidden h-px bg-white/10 group-[.collapsed]:block"></div>

            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" title="{{ $item['label'] }}" class="{{ $row }} {{ $item['active'] ? $rowOn : '' }}">
                    <span class="{{ $tile }}" style="color:{{ $item['active'] ? '#fff' : $item['color'] }};background:color-mix(in srgb, {{ $item['color'] }} {{ $item['active'] ? '0%' : '16%' }}, {{ $item['active'] ? 'rgba(255,255,255,.2)' : 'transparent' }});border-color:color-mix(in srgb, {{ $item['color'] }} 28%, transparent)"><i class="fa-solid {{ $item['icon'] }}"></i></span>
                    <span class="{{ $label }}">{{ $item['label'] }}</span>
                </a>
            @endforeach

            <!-- Back to Website (Products ke neeche) -->
            <a href="{{ $websiteUrl }}" title="Back to Website" class="{{ $row }}">
                <span class="{{ $tile }} border-white/20 bg-white/10 text-white"><i class="fa-solid fa-arrow-left"></i></span>
                <span class="{{ $label }}">Back to Website</span>
            </a>

            <!-- Account (neeche, flat buttons) -->
            <div class="mt-auto pt-4">
                <p class="px-3 pb-1.5 text-[11px] font-bold tracking-wide text-slate-500 group-[.collapsed]:hidden">Account</p>
                <div class="mb-2 hidden h-px bg-white/10 group-[.collapsed]:block"></div>

                <div class="flex flex-col gap-0.5">
                    <a href="{{ $profileUrl }}" title="My Profile" class="{{ $row }}">
                        <span class="{{ $tile }} border-red-500/30 bg-red-500/15 text-red-400"><i class="fa-solid fa-circle-user"></i></span>
                        <span class="min-w-0 flex-1 group-[.collapsed]:hidden">
                            <span class="block truncate">{{ $user?->name ?? 'Admin' }}</span>
                            @if ($user?->email)<span class="block truncate text-[10.5px] font-medium text-slate-500">{{ $user->email }}</span>@endif
                        </span>
                    </a>

                    <button type="button" id="notifBtn" title="Notifications" class="{{ $row }}">
                        <span class="{{ $tile }} relative border-sky-500/30 bg-sky-500/15 text-sky-400">
                            <i class="fa-regular fa-bell"></i>
                            <span class="absolute -right-0.5 -top-0.5 h-2 w-2 rounded-full bg-red-500 ring-2 ring-[#0b1028]"></span>
                        </span>
                        <span class="{{ $label }}">Notifications</span>
                    </button>

                    <button type="button" id="themeToggle" title="Dark / Light mode" aria-label="Toggle dark / light theme" class="{{ $row }}">
                        <span class="{{ $tile }} border-amber-500/30 bg-amber-500/15 text-amber-400">
                            <i class="fa-solid fa-moon dark:hidden"></i><i class="fa-solid fa-sun hidden dark:inline"></i>
                        </span>
                        <span class="{{ $label }}">Dark / Light mode</span>
                    </button>

                    @if (\Illuminate\Support\Facades\Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" title="Logout" class="{{ $row }} !text-red-300 hover:!bg-red-500/15 hover:!text-red-200">
                                <span class="{{ $tile }} border-red-500/30 bg-red-500/15 text-red-400"><i class="fa-solid fa-right-from-bracket"></i></span>
                                <span class="{{ $label }}">Logout</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </nav>
    </div>
</aside>

<!-- ================= Main area ================= -->
<div id="mainArea" class="flex min-h-screen flex-col transition-[margin] duration-200 lg:ml-[248px] lg:[&.expanded]:ml-[72px]">
    <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-[var(--line)] bg-[color-mix(in_srgb,var(--card)_82%,transparent)] px-4 backdrop-blur-xl sm:px-7">
        <button id="sidebarToggle" type="button" class="btn-soft grid h-10 w-10 shrink-0 place-items-center rounded-xl text-base" aria-label="Toggle sidebar"><i class="fa-solid fa-bars"></i></button>
        <div class="min-w-0">
            <p class="truncate text-sm font-extrabold">@yield('page_title', 'Dashboard')</p>
            <p class="muted hidden truncate text-xs sm:block">@yield('page_subtitle', 'Welcome to your admin panel')</p>
        </div>
    </header>

    <main class="mx-auto w-full max-w-[1500px] flex-1 space-y-5 p-4 sm:p-5 lg:p-6">
        @yield('content')
    </main>

    <footer class="muted mx-auto flex w-full max-w-[1500px] flex-wrap items-center justify-between gap-2 border-t border-[var(--line)] px-4 py-5 text-xs sm:px-6 lg:px-8">
        <p>© {{ date('Y') }} <span class="font-bold text-[var(--txt)]">View Brilliant</span>. All rights reserved.</p>
        <p>Admin panel</p>
    </footer>
</div>

<!-- Delete confirm -->
<dialog id="deleteConfirmModal"
        class="m-auto w-[calc(100%-2rem)] max-w-[330px] overflow-hidden rounded-3xl border border-[var(--line)] bg-[var(--card)] p-0 text-[var(--txt)] shadow-2xl backdrop:bg-slate-950/55 backdrop:backdrop-blur-md"
        aria-labelledby="deleteConfirmTitle" aria-describedby="deleteConfirmMessage">
    <div class="px-5 pb-5 pt-6 text-center">
        <span class="mx-auto grid h-[54px] w-[54px] place-items-center rounded-[18px] bg-red-500/10 text-xl text-red-500 ring-8 ring-red-500/10"><i class="fa-solid fa-trash"></i></span>
        <h2 id="deleteConfirmTitle" class="mt-4 text-[15px] font-extrabold">Delete this item?</h2>
        <p id="deleteConfirmMessage" class="muted mt-1 text-xs leading-5"></p>
        <div class="mt-5 flex gap-2">
            <button type="button" data-delete-cancel class="btn-soft flex-1 rounded-xl py-2.5 text-xs font-semibold">Cancel</button>
            <button type="button" data-delete-confirm class="flex-1 rounded-xl bg-red-600 py-2.5 text-xs font-bold text-white shadow-lg shadow-red-600/40 transition hover:bg-red-700">Delete</button>
        </div>
    </div>
</dialog>

<script>
    const sidebar = document.getElementById('sidebar');
    const mainArea = document.getElementById('mainArea');
    const overlay = document.getElementById('overlay');
    const sideScroll = document.getElementById('sideScroll');
    const sideWrap = document.getElementById('sideWrap');
    const isMobile = () => window.innerWidth < 1024;

    const closeMobile = () => { sidebar.classList.remove('mobile-open'); overlay.classList.add('hidden'); };
    const updateSideFade = () => {
        const max = sideScroll.scrollHeight - sideScroll.clientHeight;
        sideWrap.classList.toggle('fade-top', sideScroll.scrollTop > 4);
        sideWrap.classList.toggle('fade-bottom', max > 4 && sideScroll.scrollTop < max - 4);
    };

    document.getElementById('sidebarToggle').addEventListener('click', () => {
        if (isMobile()) {
            const open = sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('hidden', !open);
        } else {
            sidebar.classList.toggle('collapsed');
            mainArea.classList.toggle('expanded');
        }
        setTimeout(updateSideFade, 250);
    });
    sidebar.querySelectorAll('a').forEach(a => a.addEventListener('click', () => { if (isMobile()) closeMobile(); }));
    overlay.addEventListener('click', closeMobile);
    window.addEventListener('resize', () => {
        if (!isMobile()) closeMobile();
        else { sidebar.classList.remove('collapsed'); mainArea.classList.remove('expanded'); }
        updateSideFade();
    });

    // Sidebar scroll fade + active link nazar aaye
    sideScroll.addEventListener('scroll', updateSideFade, { passive: true });
    sideScroll.querySelector('.before\\:absolute')?.scrollIntoView({ block: 'nearest' });
    updateSideFade();

    // Theme toggle (saved in browser)
    document.getElementById('themeToggle').addEventListener('click', () => {
        const dark = document.documentElement.classList.toggle('dark');
        try { localStorage.setItem('vbTheme', dark ? 'dark' : 'light'); } catch (e) {}
    });

    // Delete confirm modal
    const deleteModal = document.getElementById('deleteConfirmModal');
    const deleteMessage = document.getElementById('deleteConfirmMessage');
    let pendingDeleteForm = null;

    document.querySelectorAll('form[data-confirm-delete]').forEach(form => {
        form.addEventListener('submit', event => {
            if (form.dataset.deleteConfirmed === 'true') { delete form.dataset.deleteConfirmed; return; }
            if (typeof deleteModal.showModal !== 'function') {
                if (!window.confirm(form.dataset.confirmDelete)) event.preventDefault();
                return;
            }
            event.preventDefault();
            pendingDeleteForm = form;
            deleteMessage.textContent = form.dataset.confirmDelete;
            deleteModal.showModal();
        });
    });
    document.querySelector('[data-delete-cancel]').addEventListener('click', () => deleteModal.close());
    document.querySelector('[data-delete-confirm]').addEventListener('click', () => {
        if (!pendingDeleteForm) return;
        const form = pendingDeleteForm;
        pendingDeleteForm = null;
        form.dataset.deleteConfirmed = 'true';
        deleteModal.close();
        form.requestSubmit();
    });
    deleteModal.addEventListener('close', () => { pendingDeleteForm = null; });
    deleteModal.addEventListener('click', event => { if (event.target === deleteModal) deleteModal.close(); });
</script>
@stack('scripts')
</body>
</html>