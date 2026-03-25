@props(['vehicleData' => []])
<section class="relative border-b border-border bg-gradient-to-b from-surface-light to-surface py-14 sm:py-18">
    <div class="container-default">
        <div class="mx-auto max-w-4xl">
            <h2 class="section-title-center text-content-primary">Search by Vehicle</h2>
            <p class="body mx-auto mt-3 max-w-xl text-center text-content-secondary">Select your car to find compatible accessories.</p>
            <div class="mt-10 rounded-lg border border-border bg-white p-8 shadow-card sm:p-10">
                <form id="vehicle-selector-form" action="{{ route('browse-by-car.index') }}" method="get" class="space-y-6 sm:flex sm:flex-wrap sm:items-end sm:gap-5 sm:space-y-0">
                    <div class="flex-1 sm:min-w-[200px]">
                        <label for="vehicle-brand" class="body-sm mb-2.5 block font-bold text-content-primary">Select Car Brand</label>
                        <select id="vehicle-brand" name="brand" class="select-field w-full py-4 text-base">
                            <option value="">Choose brand</option>
                            @foreach($vehicleData as $b)
                                <option value="{{ $b['slug'] }}">{{ $b['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-1 sm:min-w-[200px]">
                        <label for="vehicle-model" class="body-sm mb-2.5 block font-bold text-content-primary">Select Car Model</label>
                        <select id="vehicle-model" name="model" class="select-field w-full py-4 text-base disabled:opacity-50" disabled>
                            <option value="">Choose model</option>
                        </select>
                    </div>
                    <div class="w-full sm:w-auto sm:shrink-0">
                        <button type="button" id="vehicle-find-btn" class="btn-primary btn-lg w-full sm:w-auto">Search Accessories</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@push('scripts')
<script>
(function() {
    var vehicleData = @json($vehicleData);
    var brandSelect = document.getElementById('vehicle-brand');
    var modelSelect = document.getElementById('vehicle-model');
    var form = document.getElementById('vehicle-selector-form');
    var findBtn = document.getElementById('vehicle-find-btn');
    if (!brandSelect || !modelSelect || !findBtn) return;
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
    findBtn.addEventListener('click', function() {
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
