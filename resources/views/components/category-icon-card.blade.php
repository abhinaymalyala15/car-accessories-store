@props(['name', 'slug' => null])
<a href="{{ $slug ? route('category.show', $slug) : route('shop') }}" class="group flex flex-col items-center rounded-lg border border-border bg-white p-6 shadow-card transition-all duration-300 ease-smooth hover:-translate-y-0.5 hover:border-accent-200 hover:shadow-card-hover">
    <span class="flex h-14 w-14 items-center justify-center rounded-full border border-border bg-accent-50 text-accent-500 transition duration-300 ease-smooth group-hover:scale-110 group-hover:border-accent-200 group-hover:bg-accent-100">
        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
    </span>
    <span class="mt-3 text-center text-sm font-semibold text-content-primary transition group-hover:text-accent-500">{{ $name }}</span>
</a>
