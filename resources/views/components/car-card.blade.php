@props(['url', 'name', 'image' => null])
<a href="{{ $url }}" class="group flex flex-col overflow-hidden rounded-lg border border-border bg-white shadow-card transition-all duration-300 ease-smooth hover:-translate-y-1 hover:shadow-card-hover">
    <div class="aspect-[4/3] flex items-center justify-center overflow-hidden bg-surface-light text-accent-500">
        @if($image)
            <img src="{{ $image }}" alt="{{ $name }}" class="h-full w-full object-cover transition duration-300 ease-smooth group-hover:scale-105" />
        @else
            <svg class="h-20 w-20 transition duration-300 ease-smooth group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h8m-8 4h8m-3-7v14m0 0l-3-3m3 3l3-3" /></svg>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-5">
        <h3 class="heading-3 line-clamp-2 text-content-primary">{{ $name }}</h3>
        <span class="btn-primary mt-4 inline-flex w-full justify-center py-2.5">View Accessories</span>
    </div>
</a>
