@php
    $selectedCar = session('selected_car');
@endphp
<header id="main-nav" class="sticky top-0 z-50 w-full bg-white text-content-primary shadow-nav">
    <div class="border-b border-border bg-surface-light">
        <div class="mx-auto flex min-h-11 max-w-[1200px] items-center justify-between px-5 py-2.5 sm:px-8 lg:px-10">
            <div class="flex items-center gap-6 text-xs sm:text-sm">
                <span class="text-content-secondary">Free shipping</span>
                <a href="{{ route('contact') }}" class="text-content-secondary transition duration-300 ease-smooth hover:text-accent-500">Help</a>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('shop') }}" class="flex items-center justify-center rounded-lg p-2 text-content-primary transition duration-300 ease-smooth hover:text-accent-500" title="Wishlist" aria-label="Wishlist">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                </a>
                <a href="{{ route('contact') }}" class="flex items-center justify-center rounded-lg p-2 text-content-primary transition duration-300 ease-smooth hover:text-accent-500" title="Account" aria-label="Account">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                </a>
                <a href="{{ route('cart.index') }}" class="relative flex items-center gap-2 rounded-lg p-2 text-content-primary transition duration-300 ease-smooth hover:text-accent-500" title="Cart" aria-label="Cart">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    <span class="hidden text-sm font-medium sm:inline">₹{{ number_format(cart_total(), 0) }}</span>
                    @if(cart_count() > 0)
                        <span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-[18px] items-center justify-center rounded-full bg-accent-500 px-1 text-xs font-bold text-white">{{ cart_count() }}</span>
                    @endif
                </a>
            </div>
        </div>
    </div>

    <div class="border-b border-border bg-white">
        <div class="mx-auto flex min-h-[4.75rem] max-w-[1200px] items-center justify-between gap-6 px-5 py-3.5 sm:px-8 lg:px-10">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3 font-display text-xl font-bold tracking-tight text-content-primary transition duration-300 ease-smooth hover:text-accent-500">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-accent-500 text-white shadow-sm">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                </span>
                <span>AutoVio</span>
            </a>
            <form action="{{ route('shop') }}" method="get" class="flex max-w-xl flex-1 justify-center px-2 sm:px-6">
                <label for="nav-search" class="sr-only">Search products</label>
                <div class="flex w-full overflow-hidden rounded-lg border border-border bg-surface-light shadow-inner-soft transition duration-300 ease-smooth focus-within:border-accent-500 focus-within:ring-2 focus-within:ring-accent-500/20">
                    <input type="search" id="nav-search" name="q" value="{{ request('q') }}" placeholder="Search products…" class="w-full border-0 bg-transparent py-3.5 pl-4 pr-3 text-sm text-content-primary placeholder:text-content-muted focus:ring-0 focus:ring-offset-0">
                    <button type="submit" class="flex items-center justify-center bg-accent-500 px-5 text-white transition duration-300 ease-smooth hover:bg-accent-600" aria-label="Search">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </button>
                </div>
            </form>
            <button type="button" id="mobile-menu-toggle" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg text-content-primary transition duration-300 ease-smooth hover:bg-surface-light md:hidden" aria-expanded="false" aria-controls="mobile-menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
            </button>
        </div>
    </div>

    <div class="hidden border-b border-border bg-white md:block">
        <div class="mx-auto flex max-w-[1200px] items-center gap-10 px-5 pb-0 pt-1 sm:px-8 lg:px-10">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'nav-link-active' : '' }}">Home</a>
            <a href="{{ route('shop') }}" class="nav-link {{ request()->routeIs('shop', 'category.show') ? 'nav-link-active' : '' }}">Shop</a>
            <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'nav-link-active' : '' }}">Contact</a>
            <div class="ml-auto flex items-center gap-6">
            <a href="{{ route('cart.index') }}" class="nav-link flex items-center gap-2 {{ request()->routeIs('cart.*') ? 'nav-link-active' : '' }}">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                Cart · ₹{{ number_format(cart_total(), 0) }}
            </a>
            @if($selectedCar)
                <div class="flex items-center gap-2 rounded-lg border border-border bg-surface-light px-3 py-2">
                    <span class="text-xs text-content-secondary">Vehicle</span>
                    <span class="max-w-[140px] truncate text-sm font-medium text-content-primary" title="{{ $selectedCar['label'] }}">{{ $selectedCar['label'] }}</span>
                    <a href="{{ route('browse-by-car.clear-selected') }}" class="rounded p-1 text-accent-500 transition duration-300 ease-smooth hover:bg-accent-50" title="Change car" aria-label="Change car">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </a>
                </div>
            @endif
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="hidden border-t border-border bg-surface-light md:hidden" aria-hidden="true">
        <div class="mx-auto max-w-[1200px] space-y-5 px-5 py-6 sm:px-8 lg:px-10">
            <form action="{{ route('shop') }}" method="get">
                <div class="flex overflow-hidden rounded-lg border border-border bg-white">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search…" class="w-full border-0 bg-transparent py-3 pl-4 text-sm text-content-primary placeholder:text-content-muted focus:ring-0">
                    <button type="submit" class="bg-accent-500 px-5 text-sm font-semibold text-white transition ease-smooth hover:bg-accent-600">Search</button>
                </div>
            </form>
            @if($selectedCar)
                <div class="flex items-center justify-between rounded-lg border border-border bg-white px-4 py-3">
                    <span class="text-sm text-content-secondary">Vehicle: <strong class="text-content-primary">{{ $selectedCar['label'] }}</strong></span>
                    <a href="{{ route('browse-by-car.clear-selected') }}" class="text-sm font-semibold text-accent-500">Change</a>
                </div>
            @endif
            <nav class="flex flex-col gap-1 pt-2 text-left">
                <a href="{{ route('home') }}" class="rounded-lg px-4 py-3.5 text-left text-sm font-medium text-content-primary transition ease-smooth hover:bg-white">Home</a>
                <a href="{{ route('shop') }}" class="rounded-lg px-4 py-3.5 text-left text-sm font-medium text-content-primary transition ease-smooth hover:bg-white">Shop</a>
                <a href="{{ route('contact') }}" class="rounded-lg px-4 py-3.5 text-left text-sm font-medium text-content-primary transition ease-smooth hover:bg-white">Contact</a>
                <a href="{{ route('cart.index') }}" class="rounded-lg px-4 py-3.5 text-left text-sm font-medium text-content-primary transition ease-smooth hover:bg-white">Cart</a>
            </nav>
        </div>
    </div>
</header>
<script>
(function(){var t=document.getElementById('mobile-menu-toggle'),m=document.getElementById('mobile-menu');if(t)t.addEventListener('click',function(){m.classList.toggle('hidden');this.setAttribute('aria-expanded',this.getAttribute('aria-expanded')!=='true');});})();
</script>
