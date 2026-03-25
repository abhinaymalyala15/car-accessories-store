@extends('layouts.app')

@section('title', 'Shop')

@section('content')
    <section class="site-section border-border bg-surface-light" data-aos="fade-up" data-aos-duration="600">
        <div class="site-section-inner text-center">
            <h1 class="section-title text-content-primary">Shop</h1>
            <nav class="mt-4 text-sm text-content-secondary" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="link-hover">Home</a>
                <span class="mx-2 text-content-muted">/</span>
                <span class="font-medium text-content-primary">Shop</span>
            </nav>
        </div>
    </section>

    <div class="site-section border-border bg-white">
        <div class="container-default py-12 sm:py-16 lg:py-20">
            <div class="flex flex-col gap-10 lg:flex-row lg:gap-12">
                <aside class="lg:w-72 lg:shrink-0 text-left">
                    <x-filter-sidebar
                        :action="route('shop')"
                        :categories="$categories"
                        :brands="$brands"
                        :carModels="$carModels"
                    />
                </aside>
                <div class="min-w-0 flex-1 text-left">
                    <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="body-sm text-content-secondary">Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results</p>
                        <form method="get" action="{{ route('shop') }}" class="flex items-center gap-2">
                            @foreach(request()->except('sort') as $key => $value)
                                @if(is_array($value))
                                    @foreach($value as $v)
                                        <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                    @endforeach
                                @else
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endif
                            @endforeach
                            <label for="sort" class="body-sm whitespace-nowrap font-medium text-content-primary">Sort by</label>
                            <select id="sort" name="sort" onchange="this.form.submit()" class="input-field w-full min-w-[180px] py-2.5 text-sm sm:w-auto">
                                <option value="" {{ request('sort', '') === '' ? 'selected' : '' }}>Default sorting</option>
                                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest products</option>
                            </select>
                        </form>
                    </div>
                    @if($products->isNotEmpty())
                        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3 lg:gap-10">
                            @foreach($products as $product)
                                <div data-aos="fade-up" data-aos-delay="{{ min($loop->index * 70, 350) }}" data-aos-duration="650">
                                    <x-ui.product-card :product="$product" :showRating="true" />
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-12 lg:mt-16">
                            {{ $products->links() }}
                        </div>
                    @else
                        <div class="card-base py-16 text-center">
                            <p class="body text-content-secondary">No products match your filters.</p>
                            <a href="{{ route('shop') }}" class="link-hover mt-3 inline-block font-semibold">Clear filters</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
