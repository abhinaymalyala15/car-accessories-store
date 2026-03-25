@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <x-hero
        title="New Wheels & Tyres"
        subtitle="Premium Car Accessories Collection"
    />

    <x-search-car :vehicleData="$vehicleData" />

    <x-category-grid :categories="$categories" />

    <x-banner-grid />

    <section class="site-section border-border bg-surface-light" data-aos="fade-up" data-aos-duration="750">
        <div class="site-section-inner-premium">
            <div class="flex flex-col gap-8 sm:flex-row sm:items-end sm:justify-between sm:gap-10">
                <div class="section-heading-group">
                    <h2 class="font-display text-2xl font-bold tracking-tight text-content-primary sm:text-3xl">Featured</h2>
                    <div class="h-0.5 w-12 rounded-full bg-accent-500"></div>
                </div>
                <nav class="flex flex-wrap justify-start gap-x-8 gap-y-2 border-b border-border pb-3 sm:justify-end" aria-label="Product filters">
                    <a href="{{ route('shop') }}" class="border-b-2 border-accent-500 pb-3 text-sm font-semibold text-content-primary">All</a>
                    <a href="{{ route('new-arrivals') }}" class="border-b-2 border-transparent pb-3 text-sm font-medium text-content-secondary transition duration-300 ease-smooth hover:text-content-primary">New</a>
                    <a href="{{ route('shop', ['sort' => 'best_selling']) }}" class="border-b-2 border-transparent pb-3 text-sm font-medium text-content-secondary transition duration-300 ease-smooth hover:text-content-primary">Top selling</a>
                    <a href="{{ route('shop') }}" class="border-b-2 border-transparent pb-3 text-sm font-medium text-content-secondary transition duration-300 ease-smooth hover:text-content-primary">Specials</a>
                </nav>
            </div>
            @if($newArrivals->isNotEmpty())
                <div class="mt-10 grid grid-cols-1 gap-8 sm:mt-14 sm:grid-cols-2 sm:gap-8 lg:grid-cols-4 lg:gap-10">
                    @foreach($newArrivals as $product)
                        <div data-aos="fade-up" data-aos-delay="{{ min($loop->index * 80, 400) }}" data-aos-duration="650">
                            <x-product-card :product="$product" :showRating="true" />
                        </div>
                    @endforeach
                </div>
                <div class="mt-12 text-center sm:mt-14" data-aos="fade-up" data-aos-delay="120">
                    <a href="{{ route('shop') }}" class="btn-primary btn-lg inline-flex shadow-sm">View all <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg></a>
                </div>
            @else
                <div class="mt-8 rounded-lg border border-border bg-white py-12 text-center shadow-card sm:mt-10 sm:py-14" data-aos="fade-up">
                    <p class="text-content-secondary">No products yet. Check back soon.</p>
                    <a href="{{ route('shop') }}" class="mt-5 inline-block rounded-lg bg-accent-500 px-6 py-3 font-semibold text-white transition hover:bg-accent-600">Browse shop</a>
                </div>
            @endif
        </div>
    </section>

    <section class="site-section border-border bg-white" data-aos="fade-up" data-aos-duration="800">
        <div class="site-section-inner-premium">
            <a href="{{ route('shop') }}" class="group relative block overflow-hidden rounded-lg border border-border shadow-card transition duration-300 ease-smooth hover:-translate-y-1 hover:shadow-card-hover">
                <div class="absolute inset-0 min-h-[300px] bg-cover bg-center bg-no-repeat transition duration-700 ease-smooth will-change-transform group-hover:scale-[1.03] sm:min-h-[340px]" style="background-image:url('https://images.unsplash.com/photo-1502877338535-766e1452684a?w=1200')"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-black via-black/88 to-transparent"></div>
                <div class="relative flex min-h-[300px] flex-col justify-center px-8 py-12 text-left sm:min-h-[340px] sm:px-14 sm:py-16 lg:px-20 lg:py-20">
                    <h2 class="font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">Premium collection</h2>
                    <p class="mt-3 text-lg font-semibold text-accent-500 sm:text-xl">Up to 40% off</p>
                    <span class="btn-primary btn-lg mt-8 w-fit shadow-sm transition group-hover:scale-[1.02]">Shop now <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg></span>
                </div>
            </a>
        </div>
    </section>

    <section class="site-section border-border bg-surface-light" data-aos="fade-up" data-aos-duration="750">
        <div class="site-section-inner-premium">
            <h2 class="section-title-center font-display text-2xl font-bold tracking-tight text-content-primary sm:text-3xl">Why us</h2>
            <p class="mx-auto mt-3 max-w-lg text-center text-sm leading-relaxed text-content-secondary sm:text-base">Quality, speed, and trust on every order.</p>
            <div class="mt-12 grid grid-cols-1 gap-6 sm:mt-14 sm:grid-cols-2 sm:gap-8 lg:grid-cols-4 lg:gap-8">
                <div data-aos="fade-up" data-aos-delay="0"><x-trust-badge title="Fast Delivery" description="Quick shipping on all orders" icon="truck" bgClass="bg-accent-50" iconClass="text-accent-500" /></div>
                <div data-aos="fade-up" data-aos-delay="80"><x-trust-badge title="Secure Payments" description="100% secure checkout" icon="lock" bgClass="bg-accent-50" iconClass="text-accent-500" /></div>
                <div data-aos="fade-up" data-aos-delay="160"><x-trust-badge title="Quality Products" description="Premium & tested" icon="shield" bgClass="bg-accent-50" iconClass="text-accent-500" /></div>
                <div data-aos="fade-up" data-aos-delay="240"><x-trust-badge title="Trusted Supplier" description="Authorised partners" icon="building" bgClass="bg-accent-50" iconClass="text-accent-500" /></div>
            </div>
        </div>
    </section>
@endsection
