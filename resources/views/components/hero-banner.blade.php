@props([
    'title' => 'New Wheels & Tyres',
    'subtitle' => 'Premium Car Accessories Collection',
    'primaryCta' => ['Shop Now', 'shop'],
    'secondaryCta' => ['Browse by Car', 'browse-by-car.index'],
])
<section class="relative min-h-[500px] overflow-hidden bg-nav lg:min-h-[600px]">
    <div class="container-default relative z-10 grid min-h-[500px] items-center gap-8 py-12 lg:min-h-[600px] lg:grid-cols-2 lg:gap-12 lg:py-16">
        {{-- Left: heading, description, CTAs (left-aligned) --}}
        <div class="max-w-xl text-left">
            <h1 class="font-display text-4xl font-extrabold tracking-tight text-white drop-shadow-lg sm:text-5xl lg:text-5xl xl:text-6xl">{{ $title }}</h1>
            <p class="mt-4 text-left text-lg leading-relaxed text-white/90">{{ $subtitle }}</p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route($primaryCta[1]) }}" class="effect-lift inline-flex items-center gap-2 rounded-xl bg-accent-500 px-6 py-3.5 text-base font-bold text-white shadow-lg transition hover:bg-accent-400">
                    {{ $primaryCta[0] }}
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                </a>
                <a href="{{ route($secondaryCta[1]) }}" class="btn-outline-light inline-flex items-center gap-2 rounded-xl border-2 border-white/80 px-6 py-3.5 text-base font-semibold text-white backdrop-blur-sm hover:bg-white/20">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    {{ $secondaryCta[0] }}
                </a>
            </div>
        </div>
        {{-- Right: large car image --}}
        <div class="relative hidden lg:block">
            <div class="relative aspect-[4/3] overflow-hidden rounded-2xl shadow-2xl">
                <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=800" alt="Premium car" class="h-full w-full object-cover object-center">
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-transparent to-nav/30"></div>
            </div>
        </div>
    </div>
    {{-- Full-width background for mobile / overlay --}}
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-30 lg:opacity-0" style="background-image:url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1920')" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-nav via-nav/95 to-transparent lg:bg-none" aria-hidden="true"></div>
</section>
