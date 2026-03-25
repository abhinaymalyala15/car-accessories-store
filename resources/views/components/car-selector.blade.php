@props(['vehicleData' => []])
<section class="border-b border-border bg-surface-light py-10 sm:py-12">
    <div class="container-default">
        <h2 class="heading-2 mb-6 text-center text-content-primary">Select Your Vehicle</h2>
        <p class="body mx-auto mb-8 max-w-xl text-center text-content-secondary">Select your vehicle to view compatible accessories.</p>
        <form id="car-selector-form" action="{{ route('browse-by-car.index') }}" method="get" class="mx-auto max-w-3xl">
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="car-brand" class="body-sm mb-1.5 block font-medium text-content-primary">Select Car Brand</label>
                    <select id="car-brand" name="brand" class="select-field w-full">
                        <option value="">Choose brand</option>
                        @foreach($vehicleData as $b)
                            <option value="{{ $b['slug'] }}">{{ $b['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="car-model" class="body-sm mb-1.5 block font-medium text-content-primary">Select Car Model</label>
                    <select id="car-model" name="model" class="select-field w-full disabled:opacity-50" disabled>
                        <option value="">Choose model</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="button" id="car-search-btn" class="btn-primary w-full sm:w-auto">Search Accessories</button>
                </div>
            </div>
        </form>
    </div>
</section>
@push('scripts')
<script>
(function() {
    var vehicleData = @json($vehicleData);
    var brandSelect = document.getElementById('car-brand');
    var modelSelect = document.getElementById('car-model');
    var form = document.getElementById('car-selector-form');
    var searchBtn = document.getElementById('car-search-btn');
    if (!brandSelect || !modelSelect || !searchBtn) return;
    brandSelect.addEventListener('change', function() {
        var slug = this.value;
        var brand = vehicleData.find(function(b) { return b.slug === slug; });
        modelSelect.innerHTML = '<option value="">Choose model</option>';
        modelSelect.disabled = true;
        if (brand && brand.models && brand.models.length) {
            modelSelect.disabled = false;
            brand.models.forEach(function(m) {
                modelSelect.appendChild(new Option(m.label, m.id));
            });
        }
    });
    searchBtn.addEventListener('click', function() {
        var modelId = modelSelect.value;
        if (modelId) {
            window.location.href = '{{ url("/browse-by-car/model") }}/' + modelId;
        } else {
            var brandSlug = brandSelect.value;
            if (brandSlug) window.location.href = '{{ url("/browse-by-car") }}/' + brandSlug;
            else form.submit();
        }
    });
})();
</script>
@endpush
