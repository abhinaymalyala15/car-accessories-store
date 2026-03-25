@extends('layouts.app')

@section('title', 'Current Offers')

@section('content')
    <section class="relative border-b border-border bg-surface-light">
        <div class="container-default py-12 sm:py-16">
            <h1 class="font-display text-4xl font-extrabold tracking-tight text-content-primary sm:text-5xl">Current Offers</h1>
            <p class="body mt-2 text-content-secondary">Special deals and promotions on car accessories.</p>
        </div>
    </section>

    <div class="container-default section-spacing">
        @if($products->isNotEmpty())
            <div class="grid-product-list">
                @foreach($products as $product)
                    <div data-aos="fade-up" data-aos-delay="{{ min($loop->index * 70, 350) }}" data-aos-duration="650">
                        <x-ui.product-card :product="$product" />
                    </div>
                @endforeach
            </div>
            <div class="mt-10 flex justify-center">
                {{ $products->links() }}
            </div>
        @else
            <div class="card-base py-16 text-center">
                <p class="body text-content-secondary">No offer products at the moment. Check back soon.</p>
                <a href="{{ route('shop') }}" class="link-hover mt-4 inline-block font-semibold">Browse shop</a>
            </div>
        @endif
    </div>
@endsection
