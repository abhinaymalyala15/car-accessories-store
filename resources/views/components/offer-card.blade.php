@props(['title', 'subtitle' => '', 'ctaText' => 'View Offers', 'ctaRoute' => 'offers', 'icon' => 'truck'])
@php
$icons = [
    'truck' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />',
    'tag' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />',
    'sparkles' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />',
];
$svg = $icons[$icon] ?? $icons['truck'];
@endphp
<a href="{{ route($ctaRoute) }}" class="group relative flex min-h-[160px] flex-col justify-center overflow-hidden rounded-lg border border-border bg-white shadow-card transition-all duration-300 ease-smooth hover:-translate-y-1 hover:shadow-card-hover sm:min-h-[180px]">
    <div class="absolute inset-0 bg-gradient-to-br from-accent-50/80 via-white to-white opacity-100 transition-opacity duration-300 group-hover:from-accent-50"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_rgba(239,68,68,0.08)_0%,transparent_55%)]"></div>
    <div class="relative flex items-center gap-6 p-8 sm:p-10">
        <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-lg border border-border bg-accent-50 text-accent-500 transition-transform duration-300 ease-smooth group-hover:scale-110 group-hover:border-accent-200">
            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svg !!}</svg>
        </span>
        <div class="min-w-0 flex-1">
            <h3 class="font-display text-xl font-bold text-content-primary sm:text-2xl">{{ $title }}</h3>
            @if($subtitle)<p class="mt-1.5 text-sm text-content-secondary">{{ $subtitle }}</p>@endif
            <span class="mt-5 inline-flex items-center gap-2 rounded-lg bg-accent-500 px-5 py-3 font-bold text-white shadow-sm transition-all duration-300 ease-smooth group-hover:scale-[1.02] group-hover:bg-accent-600">
                {{ $ctaText }}
                <svg class="h-5 w-5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
            </span>
        </div>
    </div>
</a>
