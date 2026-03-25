@extends('layouts.app')



@section('title', $product->name)



@section('content')

    <div class="breadcrumb-bar">

        <div class="breadcrumb-bar-inner">

            <nav class="breadcrumb-trail" aria-label="Breadcrumb">

                <a href="{{ route('home') }}" class="link-hover text-content-secondary hover:text-content-primary">Home</a>

                <span class="text-content-muted" aria-hidden="true">/</span>

                <a href="{{ route('shop') }}" class="link-hover text-content-secondary hover:text-content-primary">Shop</a>

                @if($product->category)

                    <span class="text-content-muted" aria-hidden="true">/</span>

                    <a href="{{ route('category.show', $product->category->slug) }}" class="link-hover text-content-secondary hover:text-content-primary">{{ $product->category->name }}</a>

                @endif

                <span class="text-content-muted" aria-hidden="true">/</span>

                <span class="line-clamp-1 max-w-[min(100%,28rem)] text-content-primary">{{ $product->name }}</span>

            </nav>

        </div>

    </div>



    <div class="container-default bg-white py-12 sm:py-16 lg:py-24 xl:py-32">

        <div class="mx-auto max-w-6xl">

            <div class="grid gap-14 lg:grid-cols-2 lg:gap-20 xl:gap-24 lg:items-start">

                <div class="space-y-6 lg:sticky lg:top-28">

                    @if($product->images->count() > 0)

                        <div class="group aspect-square overflow-hidden rounded-xl border border-border bg-surface-light shadow-card lg:max-w-xl">

                            <img id="main-product-image" src="{{ \Illuminate\Support\Facades\Storage::url($product->images->first()->image_path) }}" alt="{{ $product->name }}" class="effect-product-img h-full w-full object-cover">

                        </div>

                        @if($product->images->count() > 1)

                            <div class="flex gap-3 overflow-x-auto pb-1 pt-1">

                                @foreach($product->images as $index => $img)

                                    <button type="button" class="thumbnail flex-shrink-0 rounded-lg border-2 transition duration-300 focus:outline-none focus:ring-2 focus:ring-accent-500 focus:ring-offset-2 {{ $index === 0 ? 'border-accent-500' : 'border-border hover:border-accent-300' }}" data-src="{{ \Illuminate\Support\Facades\Storage::url($img->image_path) }}">

                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($img->image_path) }}" alt="" class="h-[4.5rem] w-[4.5rem] rounded-md object-cover sm:h-24 sm:w-24">

                                    </button>

                                @endforeach

                            </div>

                        @endif

                    @else

                        <div class="flex aspect-square items-center justify-center rounded-xl border border-dashed border-border bg-surface-light text-sm text-content-muted lg:max-w-xl">No image</div>

                    @endif

                </div>



                <div class="flex min-w-0 flex-col lg:max-w-xl lg:justify-center lg:pt-4">

                    @if($product->category)

                        <a href="{{ route('category.show', $product->category->slug) }}" class="mb-4 inline-flex w-fit text-xs font-semibold uppercase tracking-[0.12em] text-content-secondary link-hover hover:text-accent-500">{{ $product->category->name }}</a>

                    @endif

                    <h1 class="text-balance font-display text-3xl font-semibold tracking-tight text-content-primary sm:text-4xl lg:text-[2.375rem] lg:leading-[1.15]">{{ $product->name }}</h1>



                    <div class="mt-6 flex items-center gap-1 text-amber-500" aria-label="5 stars">

                        @for($i = 0; $i < 5; $i++)

                            <svg class="h-5 w-5 shrink-0 sm:h-5 sm:w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>

                        @endfor

                        <span class="ml-2 text-sm font-medium text-content-secondary">(5.0)</span>

                    </div>



                    <div class="mt-10 border-t border-border pt-10">

                        <p class="font-display text-3xl font-semibold tracking-tight text-accent-500 sm:text-4xl">₹{{ number_format($product->price, 2) }}</p>



                        <div class="mt-5">

                            @if($product->stock > 0)

                                <x-ui.badge-status variant="success">In stock ({{ $product->stock }})</x-ui.badge-status>

                            @else

                                <x-ui.badge-status variant="danger">Out of stock</x-ui.badge-status>

                            @endif

                        </div>



                        <div class="mt-10 flex max-w-xl flex-col gap-4 sm:flex-row sm:items-stretch">

                            <form action="{{ route('cart.add') }}" method="POST" class="min-w-0 flex-1 sm:max-w-xs">

                                @csrf

                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                <input type="hidden" name="quantity" value="1">

                                <button type="submit" {{ $product->stock < 1 ? 'disabled' : '' }} class="btn-primary btn-lg w-full disabled:cursor-not-allowed">

                                    Add to cart

                                </button>

                            </form>

                            @if($product->stock > 0)

                                <a href="{{ route('checkout.index') }}" class="btn-primary btn-lg inline-flex flex-1 items-center justify-center sm:max-w-xs">

                                    Buy now

                                </a>

                            @else

                                <span class="btn-outline-dark btn-lg inline-flex flex-1 cursor-not-allowed items-center justify-center opacity-50 sm:max-w-xs">Buy now (out of stock)</span>

                            @endif

                        </div>

                    </div>



                    @php $hasFitment = $product->carModels->count() > 0; @endphp

                    @if($hasFitment)

                    <div class="product-tabs mt-16 lg:mt-20">

                        <div class="flex flex-wrap gap-x-10 gap-y-2 border-b border-border" role="tablist">

                            <button type="button" class="product-tab-btn -mb-px border-b-2 border-accent-500 pb-4 text-sm font-semibold text-content-primary" data-tab="desc" aria-selected="true">Description</button>

                            <button type="button" class="product-tab-btn -mb-px border-b-2 border-transparent pb-4 text-sm font-medium text-content-secondary transition hover:text-content-primary" data-tab="fit" aria-selected="false">Compatibility</button>

                        </div>

                        <div id="product-tab-desc" class="product-tab-panel pt-8">

                            @if($product->description)

                                <div class="prose-pdp">{!! nl2br(e($product->description)) !!}</div>

                            @else

                                <p class="body-sm">No description available for this product.</p>

                            @endif

                        </div>

                        <div id="product-tab-fit" class="product-tab-panel hidden pt-8">

                            <ul class="flex flex-wrap gap-2.5">

                                @foreach($product->carModels as $cm)

                                    <li class="rounded-full border border-border bg-surface-light px-4 py-1.5 text-sm leading-normal text-content-secondary">{{ $cm->brand->name ?? '' }} {{ $cm->model_name }} ({{ $cm->year }})</li>

                                @endforeach

                            </ul>

                        </div>

                    </div>

                    @else

                    <div class="mt-16 lg:mt-20">

                        <h2 class="border-b border-border pb-4 text-xs font-semibold uppercase tracking-[0.14em] text-content-secondary">Description</h2>

                        <div class="pt-8">

                            @if($product->description)

                                <div class="prose-pdp">{!! nl2br(e($product->description)) !!}</div>

                            @else

                                <p class="body-sm">No description available for this product.</p>

                            @endif

                        </div>

                    </div>

                    @endif

                </div>

            </div>

        </div>

    </div>



    @if($product->images->count() > 1)

    <script>

        document.querySelectorAll('.thumbnail').forEach(function(btn) {

            btn.addEventListener('click', function() {

                document.getElementById('main-product-image').src = this.dataset.src;

                document.querySelectorAll('.thumbnail').forEach(function(b) { b.classList.remove('border-accent-500'); b.classList.add('border-border'); });

                this.classList.remove('border-border'); this.classList.add('border-accent-500');

            });

        });

    </script>

    @endif

    @if(isset($hasFitment) && $hasFitment)

    <script>

    (function() {

        var btns = document.querySelectorAll('.product-tab-btn');

        if (!btns.length) return;

        btns.forEach(function(btn) {

            btn.addEventListener('click', function() {

                var tab = this.getAttribute('data-tab');

                btns.forEach(function(b) {

                    b.classList.remove('border-accent-500', 'font-semibold', 'text-content-primary');

                    b.classList.add('border-transparent', 'font-medium', 'text-content-secondary');

                    b.setAttribute('aria-selected', 'false');

                });

                this.classList.add('border-accent-500', 'font-semibold', 'text-content-primary');

                this.classList.remove('border-transparent', 'font-medium', 'text-content-secondary');

                this.setAttribute('aria-selected', 'true');

                document.querySelectorAll('.product-tab-panel').forEach(function(p) { p.classList.add('hidden'); });

                var panel = document.getElementById('product-tab-' + tab);

                if (panel) panel.classList.remove('hidden');

            });

        });

    })();

    </script>

    @endif

@endsection

