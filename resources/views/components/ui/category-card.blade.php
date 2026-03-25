@props(['category', 'productCount' => null])
<a href="{{ route('category.show', $category->slug) }}" class="group flex flex-col overflow-hidden rounded-xl border border-border bg-surface-light shadow-card transition-all duration-200 ease-smooth hover:shadow-card-hover hover:-translate-y-0.5">
    @if($category->image ?? null)
        <div class="aspect-product overflow-hidden bg-surface-muted">
            <img src="{{ \Illuminate\Support\Facades\Storage::url($category->image) }}" alt="{{ $category->name }}" class="h-full w-full object-cover transition-transform duration-300 ease-smooth group-hover:scale-105">
        </div>
    @else
        <div class="aspect-product flex items-center justify-center bg-surface-light text-accent-500">
            <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
        </div>
    @endif
    <div class="flex flex-1 flex-col p-4">
        <h3 class="heading-3 link-hover text-content-primary">{{ $category->name }}</h3>
        @if($productCount !== null)
            <p class="body-sm mt-1 text-content-secondary">{{ $productCount }} products</p>
        @endif
    </div>
</a>
