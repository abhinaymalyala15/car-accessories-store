@extends('layouts.app')
@section('title', 'Browse by Car')
@section('content')
{{-- Section 1: Short Hero --}}
<section class="relative min-h-[180px] sm:min-h-[220px] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=1600&q=80')] bg-cover bg-center"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/55 to-black/35"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/25"></div>
    <div class="container-default relative z-10 py-8 sm:py-10 text-center">
        <h1 class="font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Find Accessories for Your Car</h1>
        <p class="body-sm mx-auto mt-2 max-w-xl text-white/90">Select your vehicle to view compatible accessories.</p>
    </div>
</section>

{{-- Section 2: Vehicle Selector (top of content) --}}
@isset($vehicleData)
<x-car-selector :vehicleData="$vehicleData" />
@endisset

{{-- Section 3: Popular Cars --}}
<section class="border-b border-border bg-surface-light py-12 sm:py-14">
    <div class="container-default">
        <h2 class="section-title-center">Popular Cars</h2>
        <p class="body mt-2 max-w-xl mx-auto text-center text-content-secondary">Quick access to popular models</p>
        @if(isset($popularCars) && $popularCars->isNotEmpty())
        @php
            $carImages = [
                'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=400&h=300&fit=crop',
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=400&h=300&fit=crop',
                'https://images.unsplash.com/photo-1502877338535-766e1452684a?w=400&h=300&fit=crop',
                'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=400&h=300&fit=crop',
                'https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=400&h=300&fit=crop',
                'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=400&h=300&fit=crop',
            ];
        @endphp
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mt-8">
            @foreach($popularCars as $car)
            <x-car-card
                :url="route('browse-by-car.products', $car->id)"
                :name="$car->brand->name . ' ' . $car->model_name"
                :image="$carImages[$loop->index % count($carImages)]"
            />
            @endforeach
        </div>
        @else
        <p class="body text-center text-content-secondary mt-6">Popular car models will appear here once added.</p>
        @endif
    </div>
</section>

{{-- Section 4: Browse by Brand --}}
<section class="border-b border-border bg-white py-12 sm:py-14">
    <div class="container-default">
        <h2 class="section-title-center">Browse by Brand</h2>
        <p class="body mt-2 max-w-xl mx-auto text-center text-content-secondary">Select a brand to see compatible models</p>
        @if($brands->isEmpty())
        <div class="card-base py-16 text-center mt-8">
            <p class="body">No brands available yet.</p>
            <a href="{{ route('shop') }}" class="link-hover mt-2 inline-block font-semibold">Browse shop</a>
        </div>
        @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5 mt-8">
            @foreach($brands as $brand)
            <x-brand-card :brand="$brand" />
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection
