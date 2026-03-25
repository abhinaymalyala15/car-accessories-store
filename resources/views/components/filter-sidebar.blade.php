@props(['action', 'categories' => [], 'brands' => [], 'carModels' => []])
@php
    $minPrice = (float) request('min_price', 0);
    $maxPrice = (float) request('max_price', 100000);
    $sliderMax = 100000;
@endphp
<aside class="space-y-5 lg:sticky lg:top-28">
    <div class="rounded-lg border border-border bg-white p-6 shadow-card">
        <h3 class="mb-5 text-xs font-semibold uppercase tracking-[0.15em] text-content-secondary">Categories</h3>
        <ul class="space-y-0.5">
            <li>
                <a href="{{ $action }}" class="block rounded-lg py-2.5 text-sm text-content-secondary transition duration-300 ease-smooth hover:text-content-primary {{ !request('category') ? 'font-semibold text-accent-500' : '' }}">
                    All products
                </a>
            </li>
            @foreach($categories as $c)
                <li>
                    <a href="{{ $action }}?category={{ $c->id }}" class="block rounded-lg py-2.5 text-sm text-content-secondary transition duration-300 ease-smooth hover:text-content-primary {{ request('category') == $c->id ? 'font-semibold text-accent-500' : '' }}">
                        {{ $c->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="rounded-lg border border-border bg-white p-6 shadow-card">
        <h3 class="mb-5 text-xs font-semibold uppercase tracking-[0.15em] text-content-secondary">Price</h3>
        <form method="get" action="{{ $action }}" id="price-filter-form" class="space-y-4">
            @foreach(request()->except(['min_price', 'max_price', 'sort']) as $key => $value)
                @if(is_array($value))
                    @foreach($value as $v)
                        <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                    @endforeach
                @else
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
            <div class="space-y-3">
                <p class="body-sm font-medium text-content-primary">Price <span id="price-range-display" class="text-accent-500">₹{{ number_format($minPrice, 0) }} - ₹{{ number_format($maxPrice, 0) }}</span></p>
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" name="min_price" id="min_price" value="{{ request('min_price') }}" min="0" max="{{ $sliderMax }}" step="500" placeholder="Min" class="input-field py-2.5 text-sm">
                    <input type="number" name="max_price" id="max_price" value="{{ request('max_price') }}" min="0" max="{{ $sliderMax }}" step="500" placeholder="Max" class="input-field py-2.5 text-sm">
                </div>
                <div class="space-y-2">
                    <label for="price-slider-min" class="body-sm text-content-muted">Min (₹)</label>
                    <input type="range" id="price-slider-min" min="0" max="{{ $sliderMax }}" step="500" value="{{ $minPrice }}" class="h-2 w-full cursor-pointer appearance-none rounded-full bg-border accent-accent-500">
                    <label for="price-slider-max" class="body-sm text-content-muted">Max (₹)</label>
                    <input type="range" id="price-slider-max" min="0" max="{{ $sliderMax }}" step="500" value="{{ $maxPrice > 0 ? $maxPrice : $sliderMax }}" class="h-2 w-full cursor-pointer appearance-none rounded-full bg-border accent-accent-500">
                </div>
            </div>
            <button type="submit" class="btn-primary w-full py-3 text-sm">Apply</button>
        </form>
    </div>

    @if(count($brands) > 0)
    <div class="rounded-lg border border-border bg-white p-6 shadow-card">
        <h3 class="mb-5 text-xs font-semibold uppercase tracking-[0.15em] text-content-secondary">Brand</h3>
        <form method="get" action="{{ $action }}" class="space-y-2">
            @foreach(request()->except(['brand']) as $key => $value)
                @if(!in_array($key, ['page']))
                    @if(is_array($value))
                        @foreach($value as $v)
                            <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endif
            @endforeach
            <select name="brand" class="select-field w-full py-2.5 text-sm" onchange="this.form.submit()">
                <option value="">All brands</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}" {{ request('brand') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
            </select>
        </form>
    </div>
    @endif

    @if(count($carModels) > 0)
    <div class="rounded-lg border border-border bg-white p-6 shadow-card">
        <h3 class="mb-5 text-xs font-semibold uppercase tracking-[0.15em] text-content-secondary">Vehicle</h3>
        <form method="get" action="{{ $action }}" class="space-y-2">
            @foreach(request()->except(['car_model']) as $key => $value)
                @if(!in_array($key, ['page']))
                    @if(is_array($value))
                        @foreach($value as $v)
                            <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endif
            @endforeach
            <select name="car_model" class="select-field w-full py-2.5 text-sm" onchange="this.form.submit()">
                <option value="">All models</option>
                @foreach($carModels as $m)
                    <option value="{{ $m->id }}" {{ request('car_model') == $m->id ? 'selected' : '' }}>{{ $m->brand->name ?? '' }} {{ $m->model_name }} ({{ $m->year }})</option>
                @endforeach
            </select>
        </form>
    </div>
    @endif

    <a href="{{ route('shop') }}" class="effect-zoom relative block overflow-hidden rounded-lg border border-border bg-white shadow-card">
        <div class="effect-zoom-inner h-40 bg-cover bg-center bg-no-repeat" style="background-image:url('https://images.unsplash.com/photo-1502877338535-766e1452684a?w=400')"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-4">
            <p class="text-lg font-bold text-white">Sale 25% off</p>
            <p class="text-sm text-white/80">Luxury interior &amp; more</p>
        </div>
    </a>
</aside>
@push('scripts')
<script>
(function() {
    var form = document.getElementById('price-filter-form');
    var minInput = document.getElementById('min_price');
    var maxInput = document.getElementById('max_price');
    var sliderMin = document.getElementById('price-slider-min');
    var sliderMax = document.getElementById('price-slider-max');
    var display = document.getElementById('price-range-display');
    var total = {{ $sliderMax }};
    function updateDisplay() {
        var min = parseInt(minInput && minInput.value ? minInput.value : 0, 10) || 0;
        var max = parseInt(maxInput && maxInput.value ? maxInput.value : total, 10) || total;
        if (min > max) { var t = min; min = max; max = t; }
        if (display) display.textContent = '₹' + min.toLocaleString() + ' - ₹' + max.toLocaleString();
    }
    function syncSlidersToInputs() {
        if (sliderMin && minInput) minInput.value = sliderMin.value;
        if (sliderMax && maxInput) maxInput.value = sliderMax.value;
        updateDisplay();
    }
    function syncInputsToSliders() {
        if (minInput && sliderMin) sliderMin.value = minInput.value || 0;
        if (maxInput && sliderMax) sliderMax.value = maxInput.value || total;
        updateDisplay();
    }
    if (sliderMin) sliderMin.addEventListener('input', function() { if (minInput) minInput.value = this.value; updateDisplay(); });
    if (sliderMax) sliderMax.addEventListener('input', function() { if (maxInput) maxInput.value = this.value; updateDisplay(); });
    if (minInput) minInput.addEventListener('change', syncInputsToSliders);
    if (maxInput) maxInput.addEventListener('change', syncInputsToSliders);
    updateDisplay();
})();
</script>
@endpush
