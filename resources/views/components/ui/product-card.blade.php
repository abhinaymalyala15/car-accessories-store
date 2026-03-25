@props(['product', 'showDiscount' => false, 'discountPercent' => null, 'showRating' => false])
@php
$imageUrl = $product->images->first() ? \Illuminate\Support\Facades\Storage::url($product->images->first()->image_path) : 'https://via.placeholder.com/400x300?text=No+Image';
$discount = $showDiscount && $discountPercent ? $discountPercent : null;
$isNew = $product->created_at->isAfter(now()->subDays(30));
$hasOldPrice = isset($product->compare_price) && $product->compare_price && $product->compare_price > $product->price;
@endphp
<article
    class="product-tilt-card group flex flex-col overflow-hidden rounded-xl border border-border bg-white shadow-card transition-all duration-300 ease-smooth will-change-transform hover:-translate-y-1 hover:shadow-card-hover"
    style="transform-style: preserve-3d;"
    data-tilt
>
    <a href="{{ route('product.show', $product->slug) }}" class="relative block aspect-square overflow-hidden bg-surface-light sm:aspect-[5/4]" style="transform: translateZ(0);">
        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-700 ease-smooth group-hover:scale-110">
        @if($discount)
            <span class="absolute left-3 top-3 rounded-md bg-accent-500 px-2.5 py-1 text-xs font-bold uppercase tracking-wide text-white">Sale</span>
        @elseif($isNew)
            <span class="absolute right-3 top-3 rounded-md bg-accent-500 px-2.5 py-1 text-xs font-bold uppercase tracking-wide text-white">New</span>
        @endif
    </a>
    <div class="tilt-card-body flex flex-1 flex-col gap-2 p-6 text-left sm:p-7" style="transform: translateZ(28px);">
        <h3 class="font-display line-clamp-2 min-h-[2.875rem] text-base font-semibold leading-snug tracking-tight text-content-primary sm:text-lg">
            <a href="{{ route('product.show', $product->slug) }}" class="transition duration-300 ease-smooth hover:text-accent-500">{{ $product->name }}</a>
        </h3>
        @if($showRating)
            <div class="mt-2 flex items-center gap-0.5 text-amber-400/90" aria-label="Rating">
                @for($i = 0; $i < 5; $i++)
                    <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                @endfor
            </div>
        @endif
        <div class="mt-3 flex items-baseline gap-2">
            <span class="text-xl font-bold tracking-tight text-accent-500">₹{{ number_format($product->price, 2) }}</span>
            @if($hasOldPrice)
                <span class="text-sm text-content-muted line-through">₹{{ number_format($product->compare_price, 2) }}</span>
            @endif
        </div>
        <div class="mt-4 flex gap-3 sm:mt-5">
            <form action="{{ route('cart.add') }}" method="POST" class="min-w-0 flex-1">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" {{ $product->stock < 1 ? 'disabled' : '' }} class="w-full rounded-lg bg-accent-500 py-3 text-sm font-semibold text-white shadow-sm transition duration-300 ease-smooth hover:scale-[1.02] hover:bg-accent-600 disabled:opacity-50 disabled:hover:scale-100">
                    Add to cart
                </button>
            </form>
            <a href="{{ route('product.show', $product->slug) }}" class="flex-shrink-0 rounded-lg border-2 border-content-primary bg-transparent px-4 py-3 text-sm font-semibold text-content-primary transition duration-300 ease-smooth hover:scale-[1.02] hover:border-accent-500 hover:text-accent-500">
                View
            </a>
        </div>
    </div>
</article>
