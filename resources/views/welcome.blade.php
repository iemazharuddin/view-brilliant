<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>View Brilliant | Technology & IT Products</title>
<meta name="description" content="Shop laptops, computers, CCTV, networking and technology accessories at View Brilliant.">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<script>
tailwind.config = { theme: { extend: {
    fontFamily: { sans: ['Inter','sans-serif'], display: ['Sora','sans-serif'] },
    colors: { ink:'#08112e', brand:'#1473e6', sky:'#48afff', lime:'#c8f560', mist:'#f2f5fb' }
}}}
</script>
<style type="text/tailwindcss">
    html{
        scrollbar-width:none;
    }
    html, body { overflow-x: clip; }
    .wrap { @apply mx-auto w-full max-w-7xl px-3 sm:px-6 lg:px-8; }
    .scroll-x { @apply flex gap-2 overflow-x-auto; scrollbar-width: none; }
    .chip { @apply flex shrink-0 items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-ink hover:border-brand; }
    .chip.on { @apply border-brand bg-brand text-white; }
    .arrow { @apply hidden h-9 w-9 shrink-0 place-items-center rounded-full bg-ink text-xs text-white hover:bg-brand sm:grid; }
    .title { @apply mb-2 mt-5 font-display text-sm font-bold text-ink; }
    .row { @apply flex min-h-[44px] cursor-pointer items-center gap-3 rounded-xl px-3 hover:bg-mist; }
    .pill { @apply cursor-pointer rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold capitalize; }
    .pill:has(input:checked), .pill.on { @apply border-ink bg-ink text-white; }
    .tab { @apply flex flex-col items-center gap-1 py-2 text-[11px] font-semibold text-slate-500; }
    .tab i { @apply text-lg; }
    @media (max-width: 1023px) {
        #filters { @apply invisible fixed inset-x-0 bottom-0 z-[70] max-h-[82vh] translate-y-full overflow-y-auto rounded-t-3xl transition-all duration-300; }
        #filters.open { @apply visible translate-y-0; }
    }
</style>
</head>
<body class="bg-mist font-sans text-slate-600 antialiased">

@php
    $whatsapp = '923001234567'; // apna WhatsApp number
    $cats = $categories ?? collect();
    $selected = (int) request('category');
    // Category select ho to usi category ke products, warna latest products
    $products = $selected
        ? \App\Models\Product::whereHas('category', fn ($q) => $q->whereKey($selected))->latest()->get()
        : ($latestProducts ?? collect());
    $heading = $selected ? (collect($cats)->firstWhere('id', $selected)->name ?? 'Category products') : 'Latest products';
    $icons = ['laptop'=>'fa-laptop','computer'=>'fa-desktop','desktop'=>'fa-desktop','cpu'=>'fa-microchip','apple'=>'fa-mobile-screen','mobile'=>'fa-mobile-screen','tablet'=>'fa-tablet-screen-button','monitor'=>'fa-display','printer'=>'fa-print','cctv'=>'fa-video','camera'=>'fa-camera','network'=>'fa-wifi','accessor'=>'fa-headphones'];
@endphp

<header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/85 backdrop-blur-xl">
    <div class="wrap flex flex-wrap items-center gap-x-5 gap-y-2 py-3">
        <a href="{{ route('home') }}" class="font-display text-lg font-extrabold text-ink sm:text-xl">View <span class="text-brand">Brilliant</span></a>
        <label class="order-last flex w-full items-center gap-2 rounded-full bg-mist px-4 md:order-none md:w-auto md:flex-1">
            <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
            <input id="search" type="search" aria-label="Search latest products" placeholder="Search laptops, CCTV, CPU" class="w-full bg-transparent py-3 text-base outline-none md:text-sm">
        </label>
        <nav class="ml-auto flex items-center gap-4 text-sm font-semibold text-ink">
            <a href="{{ route('home') }}" class="hidden lg:block">Home</a>
            @auth
                <a href="{{ route('dashboard') }}" class="hidden lg:block">Dashboard</a>
                <a href="{{ route('orders.index') }}" class="hidden lg:block">Orders</a>
            @endauth
            <a href="{{ route('cart.index') }}" aria-label="Cart" class="hidden text-lg lg:block"><i class="fa-solid fa-bag-shopping"></i></a>
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="rounded-full bg-ink px-4 py-2 text-xs font-bold text-white">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-full bg-ink px-4 py-2 text-xs font-bold text-white">Login</a>
            @endauth
        </nav>
    </div>
    <div class="wrap flex items-center gap-2 pb-3">
    <button type="button" data-scroll="-1" aria-label="Pichli categories" class="arrow"><i class="fa-solid fa-chevron-left"></i></button>
    <nav id="cats" class="scroll-x min-w-0 flex-1 scroll-smooth">
        <a href="{{ route('home') }}#products" class="chip {{ $selected ? '' : 'on' }}">All</a>
        @foreach($cats as $category)
            @php $icon = collect($icons)->first(fn ($v, $k) => str_contains(strtolower($category->name), $k), 'fa-box'); @endphp
            <a href="{{ route('home', ['category' => $category->id]) }}#products" class="chip {{ $selected === (int) $category->id ? 'on' : '' }}"><i class="fa-solid {{ $icon }}"></i>{{ $category->name }}</a>
        @endforeach
    </nav>
    <button type="button" data-scroll="1" aria-label="Agli categories" class="arrow"><i class="fa-solid fa-chevron-right"></i></button>
    </div>
</header>

<main class="wrap py-4 sm:py-6">
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-ink via-[#0d2466] to-brand px-5 py-7 text-white sm:px-10 sm:py-10">
        <div class="absolute -right-10 -top-16 h-56 w-56 rounded-full bg-sky/40 blur-3xl"></div>
        <i class="fa-solid fa-laptop absolute right-10 top-1/2 hidden -translate-y-1/2 text-[130px] text-white/10 md:block"></i>
        <div class="relative max-w-2xl">
            <h1 class="font-display text-[26px] font-extrabold leading-tight tracking-tight sm:text-4xl lg:text-5xl">Buy tech products online in Pakistan 2027</h1>
            <p class="mt-3 text-sm text-blue-100">Laptops, computers, CCTV and networking in one place.</p>
            <div class="mt-5 flex flex-wrap gap-2">
                <a href="{{ route('products.index') }}" class="rounded-full bg-lime px-5 py-2.5 text-sm font-bold text-ink">View all products</a>
                <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" class="rounded-full border border-white/30 px-5 py-2.5 text-sm font-bold hover:bg-white/10">WhatsApp us</a>
            </div>
        </div>
    </section>

    <div class="mt-5 grid grid-cols-[minmax(0,1fr)] gap-5 lg:grid-cols-[260px_minmax(0,1fr)] lg:items-start">
        <div id="shade" class="fixed inset-0 z-[60] hidden bg-ink/50 lg:hidden"></div>
        <aside id="filters" aria-label="Filters" class="bg-white p-4 text-sm lg:rounded-3xl">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-lg font-bold text-ink">Filters</h2>
                <button type="button" id="close" aria-label="Close filters" class="h-10 w-10 rounded-full bg-mist lg:hidden"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <h3 class="title">Sorting</h3>
            @foreach(['new'=>'Newest first','low'=>'Price: low to high','high'=>'Price: high to low'] as $value => $label)
                <label class="row"><input type="radio" name="sort" value="{{ $value }}" @checked($value === 'new') class="accent-brand"> {{ $label }}</label>
            @endforeach
            <h3 class="title">Availability</h3>
            <label class="row"><input id="express" type="checkbox" class="accent-brand"><i class="fa-solid fa-truck-fast text-brand"></i> Express delivery</label>
            <label class="row"><input id="stock" type="checkbox" class="accent-brand"><i class="fa-solid fa-circle-check text-brand"></i> In stock</label>
            <h3 class="title">Price range</h3>
            <div class="flex flex-wrap gap-2">
                @foreach(['0-100000'=>'Under 100k','100000-150000'=>'100k to 150k','150000-200000'=>'150k to 200k','200000-250000'=>'200k to 250k','250000-300000'=>'250k to 300k','300000-900000'=>'300k to 900k','900000-999999999'=>'Above 900k'] as $range => $label)
                    <button type="button" data-range="{{ $range }}" class="price pill normal-case">{{ $label }}</button>
                @endforeach
            </div>
            <h3 class="title">Brands</h3>
            <div class="flex flex-wrap gap-2">
                @foreach(['apple','asus','dell','hp','infinix','lenovo','honor','vivo','samsung'] as $brand)
                    <label class="pill"><input type="checkbox" class="brand sr-only" value="{{ $brand }}">{{ $brand }}</label>
                @endforeach
            </div>
            <button type="button" id="apply" class="mt-5 w-full rounded-full bg-brand py-3 font-bold text-white lg:hidden">Show results</button>
        </aside>

        <section id="products" class="min-w-0 scroll-mt-44">
            <div class="mb-3 flex items-center justify-between gap-2">
                <h2 class="font-display text-lg font-bold text-ink">{{ $heading }} (<span id="count">{{ $products->count() }}</span>)</h2>
                <button type="button" class="open-filters rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-ink lg:hidden"><i class="fa-solid fa-sliders mr-1"></i> Filters</button>
            </div>
            <div id="grid" class="grid grid-cols-2 gap-2 sm:grid-cols-4 sm:gap-3 lg:grid-cols-4 xl:grid-cols-5">
                @forelse($products as $product)
                    @php
                        $price = (float) $product->price;
                        $old = (float) ($product->old_price ?? 0);
                    @endphp
                    <article data-card data-order="{{ $loop->index }}" data-name="{{ strtolower($product->name) }}" data-price="{{ $price }}" data-express="{{ !empty($product->express_delivery) ? 1 : 0 }}" data-brand="{{ strtolower(($product->brand->name ?? (is_string($product->brand) ? $product->brand : '')) . ' ' . ($product->category->name ?? '') . ' ' . $product->name) }}" data-stock="{{ ($product->stock ?? 1) > 0 ? 1 : 0 }}" class="flex min-w-0 flex-col rounded-xl bg-white p-2 ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg hover:ring-brand/40">
                        <a href="{{ route('products.show', $product->id) }}" class="block">
                            <div class="relative grid h-28 place-items-center overflow-hidden rounded-lg bg-mist p-2">
                                @if($product->image)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-contain">
                                @else
                                    <i class="fa-solid fa-laptop text-3xl text-slate-300"></i>
                                @endif
                                @if($old > $price)
                                    <span class="absolute left-2 top-2 rounded-full bg-lime px-2 py-0.5 text-[10px] font-bold text-ink">{{ round(($old - $price) / $old * 100) }}% OFF</span>
                                @endif
                            </div>
                            <h3 class="mt-2 line-clamp-2 min-h-[2rem] text-xs font-semibold leading-4 text-ink">{{ $product->name }}</h3>
                            <p class="mt-1 font-display text-sm font-bold text-brand">Rs {{ number_format($price) }}</p>
                        </a>
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-2 flex gap-1.5">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" aria-label="Quantity" class="w-9 rounded-lg border border-slate-200 text-center text-xs">
                            <button class="min-w-0 flex-1 rounded-lg bg-ink py-2 text-[11px] font-bold text-white hover:bg-brand">Add <i class="fa-solid fa-cart-plus"></i></button>
                        </form>
                    </article>
                @empty
                    <p class="col-span-full rounded-2xl bg-white p-10 text-center text-sm">{{ $selected ? 'Is category mein abhi koi product nahi hai.' : 'No products available yet.' }}</p>
                @endforelse
            </div>
            <p id="none" class="hidden rounded-2xl bg-white p-8 text-center text-sm">No matching products. Try changing the filters.</p>
        </section>
    </div>
</main>

<footer class="mt-8 bg-ink pb-24 text-sm text-slate-400 lg:pb-0">
    <div class="wrap grid grid-cols-2 gap-8 py-10 lg:grid-cols-4">
        <div class="col-span-2 lg:col-span-1">
            <p class="font-display text-xl font-bold text-white">View Brilliant</p>
            <p class="mt-3 max-w-xs leading-6">Technology products, IT essentials and helpful customer support.</p>
        </div>
        <div class="flex flex-col items-start gap-3">
            <h3 class="font-bold text-white">Shop</h3>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('home') }}#cats">Categories</a>
            <a href="{{ route('cart.index') }}">Cart</a>
        </div>
        <div class="flex flex-col items-start gap-3">
            <h3 class="font-bold text-white">Account</h3>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('orders.index') }}">My orders</a>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Create account</a>
            @endauth
        </div>
        <div class="col-span-2 lg:col-span-1">
            <h3 class="font-bold text-white">Follow us</h3>
            <div class="mt-3 flex gap-3">
                {{-- apne social page ke links yahan likhein --}}
                @foreach(['facebook-f'=>'https://facebook.com/yourpage','whatsapp'=>'https://wa.me/'.$whatsapp,'tiktok'=>'https://tiktok.com/@yourpage','instagram'=>'https://instagram.com/yourpage'] as $icon => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $icon }}" class="grid h-11 w-11 place-items-center rounded-full bg-white/10 text-lg text-white hover:bg-brand"><i class="fa-brands fa-{{ $icon }}"></i></a>
                @endforeach
            </div>
        </div>
    </div>
    <p class="wrap border-t border-white/10 py-5 text-xs">© {{ date('Y') }} View Brilliant. All rights reserved.</p>
</footer>

<a href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Assalam o Alaikum, mujhe aap ke products ke baare mein maloomat chahiye.') }}" target="_blank" rel="noopener" aria-label="WhatsApp par message karein" class="fixed bottom-24 right-4 z-50 grid h-14 w-14 place-items-center rounded-full bg-[#25D366] text-3xl text-white shadow-lg lg:bottom-6 lg:right-6"><i class="fa-brands fa-whatsapp"></i></a>

{{-- mobile bottom menu --}}
<nav class="fixed inset-x-0 bottom-0 z-50 grid grid-cols-5 border-t border-slate-200 bg-white pb-[env(safe-area-inset-bottom)] lg:hidden">
    <a href="{{ route('home') }}" class="tab text-brand"><i class="fa-solid fa-house"></i>Home</a>
    <a href="{{ route('home') }}#cats" class="tab"><i class="fa-solid fa-border-all"></i>Categories</a>
    <button type="button" class="tab open-filters"><i class="fa-solid fa-sliders"></i>Filters</button>
    <a href="{{ route('cart.index') }}" class="tab"><i class="fa-solid fa-bag-shopping"></i>Cart</a>
    @auth
        <a href="{{ route('dashboard') }}" class="tab"><i class="fa-solid fa-user"></i>Dashboard</a>
    @else
        <a href="{{ route('login') }}" class="tab"><i class="fa-solid fa-user"></i>Login</a>
    @endauth
</nav>

<script>
    const $ = id => document.getElementById(id);
    const all = s => [...document.querySelectorAll(s)];
    const cards = all('[data-card]');
    let range = null;

    function apply() {
        const term = $('search').value.trim().toLowerCase();
        const brands = all('.brand:checked').map(b => b.value);
        let shown = 0;
        cards.forEach(card => {
            const price = +card.dataset.price;
            const words = card.dataset.brand.split(/\W+/);
            const ok = card.dataset.name.includes(term)
                && (!range || (price >= range[0] && price < range[1]))
                && (!$('stock').checked || card.dataset.stock === '1')
                && (!$('express').checked || card.dataset.express === '1')
                && (!brands.length || brands.some(b => words.includes(b)));
            card.classList.toggle('hidden', !ok);
            if (ok) shown++;
        });
        $('count').textContent = shown;
        $('none').classList.toggle('hidden', shown > 0 || !cards.length);
    }
    all('[data-scroll]').forEach(btn => btn.onclick = () =>
        $('cats').scrollBy({ left: btn.dataset.scroll * $('cats').clientWidth * 0.7 }));
    $('search').oninput = apply;
    all('#stock, #express, .brand').forEach(el => el.onchange = apply);

    all('.price').forEach(btn => btn.onclick = () => {
        const on = !btn.classList.contains('on');
        all('.price').forEach(b => b.classList.remove('on'));
        btn.classList.toggle('on', on);
        range = on ? btn.dataset.range.split('-').map(Number) : null;
        apply();
    });

    all('[name="sort"]').forEach(radio => radio.onchange = () => {
        const v = radio.value;
        [...cards].sort((a, b) => v === 'new' ? a.dataset.order - b.dataset.order
            : (v === 'low' ? 1 : -1) * (a.dataset.price - b.dataset.price))
            .forEach(c => $('grid').appendChild(c));
    });

    function sheet(open) {
        $('filters').classList.toggle('open', open);
        $('shade').classList.toggle('hidden', !open);
        document.body.style.overflow = open ? 'hidden' : '';
    }
    all('.open-filters').forEach(b => b.onclick = () => sheet(true));
    ['close', 'apply', 'shade'].forEach(id => $(id).onclick = () => sheet(false));
</script>
</body>
</html>