@extends('layouts.app')

@section('title', $carModel->brand->name . ' ' . $carModel->model_name . ' – Accessories')

@section('content')
    <div class="border-b border-border bg-surface-light">
        <div class="container-default py-3">
            <nav class="body-sm text-content-secondary">
                <a href="{{ route('home') }}" class="link-hover">Home</a>
                <span class="mx-2 text-content-muted">/</span>
                <a href="{{ route('browse-by-car.index') }}" class="link-hover">Browse by Car</a>
                <span class="mx-2 text-content-muted">/</span>
                <a href="{{ route('browse-by-car.brand', $carModel->brand->slug) }}" class="link-hover">{{ $carModel->brand->name }}</a>
                <span class="mx-2 text-content-muted">/</span>
                <span class="font-medium text-content-primary">{{ $carModel->model_name }} ({{ $carModel->year }})</span>
            </nav>
        </div>
    </div>

    <div class="container-default section-spacing-sm">
        <h1 class="heading-1 mb-2 text-content-primary">{{ $carModel->brand->name }} {{ $carModel->model_name }} ({{ $carModel->year }})</h1>
        <p class="body-sm mb-6 text-content-secondary">Compatible accessories</p>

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
                <p class="body">No compatible products for this model yet.</p>
                <a href="{{ route('shop') }}" class="link-hover mt-2 inline-block font-semibold">Browse all products</a>
            </div>
        @endif
    </div>
@endsection
