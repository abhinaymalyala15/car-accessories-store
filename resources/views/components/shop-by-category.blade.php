@props(['categories' => []])
@php
$defaultCategories = [
    ['name' => 'Body Kits', 'slug' => 'body-kits'],
    ['name' => 'Bumper Guards', 'slug' => 'bumper-guards'],
    ['name' => 'Foot Steps', 'slug' => 'foot-steps'],
    ['name' => 'Roof Rails', 'slug' => 'roof-rails'],
    ['name' => 'Spoilers', 'slug' => 'spoilers'],
    ['name' => 'Parcel Trays', 'slug' => 'parcel-trays'],
    ['name' => 'Car Mats', 'slug' => 'car-mats'],
    ['name' => 'Interior Accessories', 'slug' => 'interior'],
];
$items = $categories->count() >= 4 ? $categories->take(8) : collect($defaultCategories)->take(8);
@endphp
<section class="site-section border-border bg-white">
    <div class="site-section-inner">
        <h2 class="section-title-left text-content-primary">Shop by Category</h2>
        <div class="mt-2 h-1 w-16 rounded-full bg-accent-500"></div>
        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($items as $cat)
                @php
                    $name = is_object($cat) ? $cat->name : $cat['name'];
                    $slug = is_object($cat) ? $cat->slug : ($cat['slug'] ?? '');
                    $url = is_object($cat) && $slug ? route('category.show', $slug) : route('shop');
                @endphp
                <a href="{{ $url }}" class="effect-lift group flex flex-col items-center rounded-lg border border-border bg-white p-6 shadow-card transition duration-300 ease-smooth hover:border-accent-200 hover:shadow-card-hover">
                    <span class="flex h-20 w-20 items-center justify-center rounded-full border border-border bg-accent-50 text-accent-500 transition duration-300 ease-smooth group-hover:border-accent-200 group-hover:bg-accent-100 sm:h-24 sm:w-24">
                        @if(is_object($cat) && $cat->image)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($cat->image) }}" alt="" class="h-10 w-10 rounded-full object-cover sm:h-12 sm:w-12">
                        @else
                            <svg class="h-8 w-8 sm:h-10 sm:w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                        @endif
                    </span>
                    <span class="mt-4 text-center text-sm font-semibold text-content-primary transition duration-300 group-hover:text-accent-500">{{ $name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
