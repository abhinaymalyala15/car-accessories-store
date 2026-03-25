@extends('layouts.app')
@section('title', $brand->name . ' – Browse by Car')
@section('content')
<div class="border-b border-border bg-surface-light">
    <div class="container-default py-3">
        <nav class="body-sm text-content-secondary">
            <a href="{{ route('home') }}" class="link-hover">Home</a>
            <span class="mx-2 text-content-muted">/</span>
            <a href="{{ route('browse-by-car.index') }}" class="link-hover">Browse by Car</a>
            <span class="mx-2 text-content-muted">/</span>
            <span class="font-medium text-content-primary">{{ $brand->name }}</span>
        </nav>
    </div>
</div>
<div class="container-default section-spacing-sm">
    <h1 class="heading-1 mb-6 text-content-primary">{{ $brand->name }}</h1>
    @if($carModels->isEmpty())
    <div class="card-base py-16 text-center">
        <p class="body">No car models for this brand yet.</p>
        <a href="{{ route('browse-by-car.index') }}" class="link-hover mt-2 inline-block font-semibold">Back to brands</a>
    </div>
    @else
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($carModels as $model)
        <a href="{{ route('browse-by-car.products', $model) }}" class="card-base flex items-center justify-between p-4 hover:-translate-y-0.5 transition-all">
            <span class="font-semibold text-content-primary">{{ $model->model_name }}</span>
            <span class="body-sm text-content-muted">{{ $model->year }}</span>
        </a>
        @endforeach
    </div>
    @endif
</div>
@endsection
