@props(['vehicleData' => []])
<section class="relative z-10 -mt-10 px-4 sm:px-6 lg:px-8">
    <div class="container-default flex justify-center">
        <div class="w-full max-w-4xl rounded-lg border border-border bg-white p-6 shadow-card sm:p-8">
            <h2 class="text-center font-display text-xl font-bold text-content-primary sm:text-2xl">Search Accessories by Car</h2>
            <p class="mt-1 text-center text-sm text-content-secondary">Select your brand and model to find compatible accessories</p>
            <form id="home-vehicle-form" action="{{ route('browse-by-car.index') }}" method="get" class="mt-6 grid gap-4 sm:grid-cols-3 sm:items-end sm:gap-4">
                <div>
                    <label for="home-brand" class="body-sm mb-2 block font-medium text-content-primary">Select Brand</label>
                    <select id="home-brand" name="brand" class="input-field w-full py-3">
                        <option value="">Choose brand</option>
                        @foreach($vehicleData as $b)
                            <option value="{{ $b['slug'] }}">{{ $b['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="home-model" class="body-sm mb-2 block font-medium text-content-primary">Select Model</label>
                    <select id="home-model" name="model" class="input-field w-full py-3 disabled:opacity-60" disabled>
                        <option value="">Choose model</option>
                    </select>
                </div>
                <div>
                    <button type="button" id="home-vehicle-btn" class="btn-primary w-full py-3.5">View Compatible Accessories</button>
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
        modelSelect.innerHTML = '<option value="">Choose model</option>';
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
