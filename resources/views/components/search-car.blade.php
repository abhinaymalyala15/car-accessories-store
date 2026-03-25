@props(['vehicleData' => []])
<section class="relative z-10 -mt-16 px-4 pb-4 sm:-mt-20 sm:px-6 lg:px-8" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
    <div class="mx-auto flex max-w-[1200px] justify-center">
        <div
            id="search-by-car-card"
            class="w-full max-w-3xl rounded-lg border border-border bg-white p-8 shadow-card transition-all duration-300 ease-smooth hover:-translate-y-0.5 hover:shadow-card-hover sm:p-10 lg:p-12"
        >
            <h2 class="text-center font-display text-xl font-bold tracking-tight text-content-primary sm:text-2xl">Find parts for your car</h2>
            <p class="mx-auto mt-3 max-w-md text-center text-sm leading-relaxed text-content-secondary sm:text-base">Choose brand and model to see compatible accessories.</p>
            <form id="home-vehicle-form" action="{{ route('browse-by-car.index') }}" method="get" class="mt-8 grid gap-6 sm:grid-cols-3 sm:items-end sm:gap-6">
                <div>
                    <label for="home-brand" class="body-sm mb-2 block font-medium text-content-primary">Brand</label>
                    <select id="home-brand" name="brand" class="input-field w-full">
                        <option value="">Select brand</option>
                        @foreach($vehicleData as $b)
                            <option value="{{ $b['slug'] }}">{{ $b['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="home-model" class="body-sm mb-2 block font-medium text-content-primary">Model</label>
                    <select id="home-model" name="model" class="input-field w-full disabled:opacity-50" disabled>
                        <option value="">Select model</option>
                    </select>
                </div>
                <div>
                    <button type="button" id="home-vehicle-btn" class="btn-primary btn-lg w-full">View accessories</button>
                </div>
            </form>
        </div>
    </div>
</section>
@push('scripts')
<script>
(function() {
    var vehicleData = @json($vehicleData);
    var brandSelect = document.getElementById('home-brand');
    var modelSelect = document.getElementById('home-model');
    var btn = document.getElementById('home-vehicle-btn');
    if (!brandSelect || !modelSelect || !btn) return;
    brandSelect.addEventListener('change', function() {
        var slug = this.value;
        var brand = vehicleData.find(function(b) { return b.slug === slug; });
        modelSelect.innerHTML = '<option value="">Select model</option>';
        modelSelect.disabled = true;
        if (brand && brand.models && brand.models.length) {
            modelSelect.disabled = false;
            brand.models.forEach(function(m) {
                modelSelect.appendChild(new Option(m.label, m.id));
            });
        }
    });
    btn.addEventListener('click', function() {
        var modelId = modelSelect.value;
        if (modelId) {
            window.location.href = '{{ url("/browse-by-car/model") }}/' + modelId;
        } else {
            var brandSlug = brandSelect.value;
            if (brandSlug) window.location.href = '{{ url("/browse-by-car") }}/' + brandSlug;
            else document.getElementById('home-vehicle-form').submit();
        }
    });
})();
</script>
@endpush
