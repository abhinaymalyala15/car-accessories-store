@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <div class="border-b border-border bg-surface-light">
        <div class="container-default py-4">
            <nav class="body-sm text-content-secondary">
                <a href="{{ route('home') }}" class="link-hover">Home</a>
                <span class="mx-2 text-content-muted">/</span>
                <a href="{{ route('shop') }}" class="link-hover">Shop</a>
                <span class="mx-2 text-content-muted">/</span>
                <span class="font-medium text-content-primary">{{ $category->name }}</span>
            </nav>
        </div>
    </div>

    <div class="container-default section-spacing-sm">
        <div class="flex flex-col gap-10 lg:flex-row lg:gap-12">
            <aside class="w-full shrink-0 lg:w-64 xl:w-72">
                <x-filter-sidebar :action="route('category.show', $category->slug)" :categories="[]" :brands="$brands" :carModels="$carModels ?? []" />
            </aside>

            <div class="min-w-0 flex-1">
                <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="body-sm text-content-secondary">{{ $products->total() }} product(s)</p>
                    <form method="get" class="flex items-center gap-2">
                        @foreach (request()->except('sort') as $key => $val)
                            @if($val)<input type="hidden" name="{{ $key }}" value="{{ $val }}">@endif
                        @endforeach
                        <label for="sort" class="body-sm whitespace-nowrap font-medium text-content-primary">Sort by:</label>
                        <select name="sort" id="sort" onchange="this.form.submit()" class="select-field w-auto min-w-[160px] py-2.5 text-sm">
                            <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price Low to High</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price High to Low</option>
                            <option value="best_selling" {{ request('sort') === 'best_selling' ? 'selected' : '' }}>Best Selling</option>
                        </select>
                    </form>
                </div>

                @if($products->count() > 0)
                    <div class="grid-product-list">
                        @foreach ($products as $product)
                            <div data-aos="fade-up" data-aos-delay="{{ min($loop->index * 70, 350) }}" data-aos-duration="650">
                                <x-ui.product-card :product="$product" />
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-10">{{ $products->links() }}</div>
                @else
                    <div class="card-base py-16 text-center">
                        <p class="body text-content-secondary">No products in this category with the selected filters.</p>
                        <a href="{{ route('category.show', $category->slug) }}" class="link-hover mt-2 inline-block font-semibold">Clear filters</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
