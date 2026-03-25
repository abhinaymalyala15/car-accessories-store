@props(['title', 'subtitle' => '', 'ctaText' => 'SHOP NOW', 'ctaRoute' => 'shop', 'bgImage' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=600'])
<a href="{{ route($ctaRoute) }}" class="effect-zoom group relative flex h-[220px] flex-col justify-end overflow-hidden rounded-lg border border-border shadow-lg sm:h-[240px]">
    <div class="effect-zoom-inner absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image:url('{{ $bgImage }}')"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/55 to-black/25 transition-opacity duration-300 group-hover:from-black/95"></div>
    <div class="relative p-5 sm:p-6">
        <h3 class="font-display text-xl font-bold text-white sm:text-2xl">{{ $title }}</h3>
        @if($subtitle)
            <p class="mt-1 text-sm text-white/90">{{ $subtitle }}</p>
        @endif
        <span class="mt-4 inline-flex items-center gap-2 rounded-lg bg-accent-500 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition duration-300 ease-smooth group-hover:scale-[1.02] group-hover:bg-accent-600">
            {{ $ctaText }}
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
        </span>
    </div>
</a>
