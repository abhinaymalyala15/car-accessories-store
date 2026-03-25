@props([
    'title' => 'New Wheels & Tyres',
    'subtitle' => 'Premium Car Accessories Collection',
    'primaryCta' => ['Shop Now', 'shop'],
    'secondaryCta' => ['Browse by Car', 'browse-by-car.index'],
])
<section id="hero-section" class="relative min-h-[520px] overflow-hidden sm:min-h-[560px] lg:min-h-[600px]">
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        <div
            id="hero-bg-parallax"
            class="absolute inset-0 scale-[1.12] bg-cover bg-center bg-no-repeat will-change-transform"
            style="background-image:url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1920')"
        ></div>
    </div>
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-black/75 via-black/55 to-black/35" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/25" aria-hidden="true"></div>

    <div class="relative z-10 mx-auto flex min-h-[520px] max-w-[1200px] items-center px-4 sm:min-h-[560px] sm:px-6 lg:min-h-[600px] lg:px-8">
        <div class="max-w-2xl py-12 text-left sm:py-16 lg:py-20">
            <h1 class="hero-anim-title font-display text-4xl font-bold tracking-tighter text-white sm:text-5xl lg:text-6xl xl:text-7xl">{{ $title }}</h1>
            <p class="hero-anim-sub mt-5 max-w-lg text-base leading-relaxed text-white/85 sm:text-lg lg:text-xl">{{ $subtitle }}</p>
            <div class="hero-anim-btns mt-8 flex flex-wrap gap-4 sm:mt-10">
                <a href="{{ route($primaryCta[1]) }}" class="hero-anim-btn btn-primary btn-lg shadow-sm">
                    {{ $primaryCta[0] }}
                    <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                </a>
                <a href="{{ route($secondaryCta[1]) }}" class="hero-anim-btn inline-flex items-center justify-center gap-2 rounded-lg border-2 border-neutral-900 bg-white/95 px-8 py-4 text-base font-semibold text-neutral-900 shadow-sm transition duration-300 ease-smooth hover:scale-[1.02] hover:bg-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    {{ $secondaryCta[0] }}
                </a>
            </div>
        </div>
    </div>
</section>
