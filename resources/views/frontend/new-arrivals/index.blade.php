@extends('layouts.app')
@section('title', 'New Arrivals')
@section('content')
<section class="relative border-b border-border bg-surface-light">
    <div class="container-default py-12 sm:py-16">
        <h1 class="font-display text-4xl font-extrabold tracking-tight text-content-primary sm:text-5xl">New Arrivals</h1>
        <p class="body mt-2 text-content-secondary">Latest products added to our store.</p>
    </div>
</section>
<div class="container-default section-spacing">
    @if($categories->isNotEmpty())
    <div class="mb-8 flex flex-wrap gap-2">
        <a href="{{ route('new-arrivals') }}" class="rounded-full border px-4 py-2.5 text-sm font-medium transition-all duration-300 ease-smooth {{ !request('category') ? 'border-accent-500 bg-accent-500 text-white shadow-sm hover:bg-accent-600' : 'border-border bg-white text-content-secondary hover:border-accent-200 hover:text-content-primary' }}">All</a>
        @foreach ($categories as $cat)
        <a href="{{ route('new-arrivals', ['category' => $cat->id]) }}" class="rounded-full border px-4 py-2.5 text-sm font-medium transition-all duration-300 ease-smooth {{ request('category') == $cat->id ? 'border-accent-500 bg-accent-500 text-white shadow-sm hover:bg-accent-600' : 'border-border bg-white text-content-secondary hover:border-accent-200 hover:text-content-primary' }}">{{ $cat->name }}</a>
        @endforeach
    </div>
    @endif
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
        <p class="body">No products found.</p>
        <a href="{{ route('shop') }}" class="link-hover mt-2 inline-block font-semibold">Browse shop</a>
    </div>
    @endif
</div>
@endsection
