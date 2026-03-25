@props(['brand', 'url' => null])
@php
    $slug = is_array($brand) ? ($brand['slug'] ?? '') : $brand->slug;
    $url = $url ?? route('browse-by-car.brand', $slug);
    $name = is_array($brand) ? ($brand['name'] ?? 'Brand') : ($brand->name ?? 'Brand');
    $initial = strtoupper(mb_substr($name, 0, 1));
@endphp
<a href="{{ $url }}" class="group flex flex-col items-center justify-center rounded-lg border border-border bg-white p-6 shadow-card transition-all duration-300 ease-smooth hover:-translate-y-0.5 hover:shadow-card-hover">
    <div class="flex h-20 w-20 items-center justify-center rounded-lg border border-border bg-accent-50 text-3xl font-bold tracking-tight text-accent-600 transition duration-300 ease-smooth group-hover:border-accent-200 group-hover:bg-accent-100 group-hover:scale-105" aria-hidden="true">
        {{ $initial }}
    </div>
    <h3 class="heading-3 mt-4 text-center text-content-primary">{{ $name }}</h3>
</a>
