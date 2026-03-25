<footer class="border-t border-neutral-800 bg-[#111111] text-neutral-400" data-aos="fade-up" data-aos-duration="700" data-aos-offset="40">
    <div class="mx-auto max-w-[1200px] px-5 py-20 sm:px-8 sm:py-24 lg:px-10 lg:py-28">
        <div class="grid grid-cols-1 gap-14 sm:grid-cols-2 sm:gap-16 lg:grid-cols-4 lg:gap-20">
            <div class="lg:pr-6">
                <h3 class="font-display text-xs font-semibold uppercase tracking-[0.2em] text-neutral-500">About</h3>
                <div class="mt-5 flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-accent-500 text-white shadow-sm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </span>
                    <span class="font-display text-lg font-bold text-white">AutoVio</span>
                </div>
                <p class="mt-5 text-sm leading-relaxed text-neutral-400">
                    Your trusted destination for premium car accessories. Quality products, competitive prices, and fast shipping.
                </p>
            </div>

            <div>
                <h3 class="font-display text-xs font-semibold uppercase tracking-[0.2em] text-neutral-500">Quick links</h3>
                <ul class="mt-6 space-y-3">
                    <li><a href="{{ route('home') }}" class="text-sm text-neutral-300 transition duration-300 hover:text-accent-500">Home</a></li>
                    <li><a href="{{ route('shop') }}" class="text-sm text-neutral-300 transition duration-300 hover:text-accent-500">Shop</a></li>
                    <li><a href="{{ route('browse-by-car.index') }}" class="text-sm text-neutral-300 transition duration-300 hover:text-accent-500">Browse by Car</a></li>
                    <li><a href="{{ route('new-arrivals') }}" class="text-sm text-neutral-300 transition duration-300 hover:text-accent-500">New Arrivals</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sm text-neutral-300 transition duration-300 hover:text-accent-500">Contact</a></li>
                    <li><a href="{{ route('cart.index') }}" class="text-sm text-neutral-300 transition duration-300 hover:text-accent-500">Cart</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-display text-xs font-semibold uppercase tracking-[0.2em] text-neutral-500">Categories</h3>
                <ul class="mt-6 space-y-3">
                    @forelse($categories ?? [] as $cat)
                        <li><a href="{{ route('category.show', $cat->slug) }}" class="text-sm text-neutral-300 transition duration-300 hover:text-accent-500">{{ $cat->name }}</a></li>
                    @empty
                        <li><a href="{{ route('shop') }}" class="text-sm text-neutral-300 transition duration-300 hover:text-accent-500">All Products</a></li>
                    @endforelse
                </ul>
            </div>

            <div>
                <h3 class="font-display text-xs font-semibold uppercase tracking-[0.2em] text-neutral-500">Contact</h3>
                <ul class="mt-6 space-y-4 text-sm text-neutral-300">
                    <li class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                        123 Auto Street, Motor City
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="h-5 w-5 shrink-0 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                        +91 555 123 4567
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="h-5 w-5 shrink-0 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        support@caraccessories.com
                    </li>
                </ul>
            </div>
        </div>
        <div class="mt-16 border-t border-neutral-800 pt-10 text-center sm:mt-20 sm:pt-12">
            <p class="text-sm text-neutral-500">&copy; {{ date('Y') }} Car Accessories Store. All rights reserved.</p>
        </div>
    </div>
</footer>
