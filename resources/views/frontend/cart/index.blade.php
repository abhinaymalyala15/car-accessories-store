@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
    <section class="border-b border-border bg-surface-light">
        <div class="container-default py-12 sm:py-16">
            <h1 class="section-title text-content-primary">Shopping Cart</h1>
            <p class="section-subtitle mt-1 text-content-secondary">Review your items and proceed to checkout</p>
        </div>
    </section>

    <div class="container-default py-10 sm:py-12">
        @if(session('success'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">{{ session('error') }}</div>
        @endif

        @if(count($rows) > 0)
            <div class="flex flex-col gap-10 lg:flex-row lg:gap-12">
                <div class="min-w-0 flex-1">
                    <div class="overflow-hidden rounded-lg border border-border bg-white shadow-card">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-border">
                                <thead class="bg-surface-light">
                                    <tr>
                                        <th scope="col" class="px-4 py-4 text-left text-sm font-semibold text-content-primary">Product</th>
                                        <th scope="col" class="px-4 py-4 text-right text-sm font-semibold text-content-primary">Price</th>
                                        <th scope="col" class="px-4 py-4 text-center text-sm font-semibold text-content-primary">Quantity</th>
                                        <th scope="col" class="px-4 py-4 text-right text-sm font-semibold text-content-primary">Subtotal</th>
                                        <th scope="col" class="relative w-12 px-4 py-4"><span class="sr-only">Remove</span></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border bg-white">
                                    @foreach ($rows as $row)
                                        @php
                                            $imgUrl = $row->product->images->first()
                                                ? \Illuminate\Support\Facades\Storage::url($row->product->images->first()->image_path)
                                                : 'https://via.placeholder.com/200x200?text=No+Image';
                                        @endphp
                                        <tr>
                                            <td class="px-4 py-5">
                                                <div class="flex items-center gap-4">
                                                    <a href="{{ route('product.show', $row->product->slug) }}" class="block h-24 w-24 flex-shrink-0 overflow-hidden rounded-lg border border-border bg-surface-light sm:h-28 sm:w-28">
                                                        <img src="{{ $imgUrl }}" alt="{{ $row->product->name }}" class="h-full w-full object-cover">
                                                    </a>
                                                    <div>
                                                        <a href="{{ route('product.show', $row->product->slug) }}" class="font-medium text-content-primary link-hover">{{ $row->product->name }}</a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-5 text-right font-medium text-accent-500">₹{{ number_format($row->price, 2) }}</td>
                                            <td class="whitespace-nowrap px-4 py-5">
                                                <div class="flex items-center justify-center gap-0">
                                                    <form action="{{ route('cart.update') }}" method="POST" class="inline">
                                                        @csrf
                                                        <input type="hidden" name="product_id" value="{{ $row->product->id }}">
                                                        <input type="hidden" name="quantity" value="{{ max(1, $row->quantity - 1) }}">
                                                        <button type="submit" class="inline-flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-l-lg border border-border bg-white text-content-primary transition duration-300 hover:border-accent-500 hover:bg-accent-50 disabled:opacity-50" aria-label="Decrease quantity" @if($row->quantity <= 1) disabled @endif>−</button>
                                                    </form>
                                                    <span class="inline-flex h-10 min-w-[2.5rem] items-center justify-center border-y border-border bg-surface-light px-2 text-sm font-medium text-content-primary">{{ $row->quantity }}</span>
                                                    <form action="{{ route('cart.update') }}" method="POST" class="inline">
                                                        @csrf
                                                        <input type="hidden" name="product_id" value="{{ $row->product->id }}">
                                                        <input type="hidden" name="quantity" value="{{ min($row->product->stock, $row->quantity + 1) }}">
                                                        <button type="submit" class="inline-flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-r-lg border border-border bg-white text-content-primary transition duration-300 hover:border-accent-500 hover:bg-accent-50 disabled:opacity-50" aria-label="Increase quantity" @if($row->quantity >= $row->product->stock) disabled @endif>+</button>
                                                    </form>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-5 text-right font-semibold text-accent-500">₹{{ number_format($row->subtotal, 2) }}</td>
                                            <td class="whitespace-nowrap px-4 py-5 text-right">
                                                <form action="{{ route('cart.remove') }}" method="POST" class="inline" onsubmit="return confirm('Remove this item?');">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $row->product->id }}">
                                                    <button type="submit" class="btn-danger rounded-lg p-2" aria-label="Remove item">
                                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('shop') }}" class="link-hover font-semibold text-content-primary">← Continue shopping</a>
                    </div>
                </div>

                <aside class="lg:w-96 lg:shrink-0">
                    <div class="rounded-lg border border-border bg-white p-8 shadow-card lg:sticky lg:top-28 lg:p-8">
                        <h2 class="heading-3 mb-5 text-content-primary">Order summary</h2>
                        @php
                            $subtotal = $total;
                            $shipping = $subtotal >= 3000 ? 0 : 99;
                            $orderTotal = $subtotal + $shipping;
                        @endphp
                        <dl class="space-y-3 border-b border-border pb-5">
                            <div class="flex justify-between text-content-secondary">
                                <dt>Subtotal</dt>
                                <dd class="font-medium text-content-primary">₹{{ number_format($subtotal, 2) }}</dd>
                            </div>
                            <div class="flex justify-between text-content-secondary">
                                <dt>Shipping</dt>
                                <dd class="font-medium text-content-primary">{{ $shipping === 0 ? 'Free' : '₹' . number_format($shipping, 2) }}</dd>
                            </div>
                        </dl>
                        <div class="flex justify-between pt-4 text-lg font-bold text-content-primary">
                            <dt>Total</dt>
                            <dd class="text-accent-500">₹{{ number_format($orderTotal, 2) }}</dd>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn-primary btn-lg mt-6 block w-full text-center">Proceed to Checkout</a>
                    </div>
                </aside>
            </div>
        @else
            <div class="rounded-lg border border-border bg-white py-20 text-center shadow-card">
                <p class="body text-content-secondary">Your cart is empty.</p>
                <a href="{{ route('shop') }}" class="btn-primary btn-lg mt-6 inline-block">Browse products</a>
            </div>
        @endif
    </div>
@endsection
