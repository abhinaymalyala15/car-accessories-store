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
<section class="site-section border-border bg-surface-light">
    <div class="site-section-inner-premium">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="font-display text-2xl font-bold tracking-tight text-content-primary sm:text-3xl">Categories</h2>
            <p class="mt-3 text-sm leading-relaxed text-content-secondary sm:text-base">Shop by accessory type.</p>
        </div>
        <div class="mt-12 grid grid-cols-2 gap-4 sm:mt-14 sm:grid-cols-3 sm:gap-6 md:grid-cols-4 lg:grid-cols-6 lg:gap-8 xl:grid-cols-8">
            @foreach($items as $cat)
                @php
                    $name = is_object($cat) ? $cat->name : $cat['name'];
                    $slug = is_object($cat) ? $cat->slug : ($cat['slug'] ?? '');
                    $url = is_object($cat) && $slug ? route('category.show', $slug) : route('shop');
                    $delay = min($loop->index * 60, 360);
                @endphp
                <a
                    href="{{ $url }}"
                    class="group flex flex-col items-center rounded-lg border border-border bg-white p-4 shadow-card transition-all duration-300 ease-smooth hover:z-[1] hover:-translate-y-1 hover:border-accent-500/30 hover:shadow-card-hover sm:p-5"
                    data-aos="fade-up"
                    data-aos-delay="{{ $delay }}"
                    data-aos-duration="650"
                >
                    <span class="flex h-14 w-14 flex-shrink-0 items-center justify-center overflow-hidden rounded-lg border border-border bg-surface-light transition duration-300 ease-smooth group-hover:border-accent-500/40 sm:h-16 sm:w-16">
                        @if(is_object($cat) && $cat->image)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($cat->image) }}" alt="" class="h-9 w-9 object-cover transition duration-500 ease-smooth group-hover:scale-110 sm:h-10 sm:w-10">
                        @else
                            <svg class="h-7 w-7 text-content-secondary transition duration-300 ease-smooth group-hover:scale-110 group-hover:text-accent-500 sm:h-8 sm:w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                        @endif
                    </span>
                    <span class="mt-3 text-center text-xs font-medium text-content-primary transition duration-300 ease-smooth group-hover:text-accent-500 sm:text-sm">{{ $name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
