@props(['title', 'description' => '', 'icon' => 'truck', 'bgClass' => 'bg-accent-50', 'iconClass' => 'text-accent-500'])
@php
$icons = [
    'truck' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />',
    'lock' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />',
    'shield' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />',
    'building' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />',
];
$svg = $icons[$icon] ?? $icons['truck'];
@endphp
<div class="flex flex-col items-center rounded-lg border border-border bg-white p-6 text-center shadow-card transition-all duration-300 ease-smooth hover:-translate-y-0.5 hover:shadow-card-hover sm:p-8">
    <span class="flex h-14 w-14 items-center justify-center rounded-lg border border-border {{ $bgClass }} {{ $iconClass }}">
        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svg !!}</svg>
    </span>
    <h3 class="heading-3 mt-3 text-content-primary sm:mt-4">{{ $title }}</h3>
    @if($description)<p class="body-sm mt-1.5 text-content-secondary">{{ $description }}</p>@endif
</div>
