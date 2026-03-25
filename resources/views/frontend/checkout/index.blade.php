@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <div class="container-default section-spacing-sm">
        <h1 class="heading-1 tracking-tight text-content-primary">Checkout</h1>

        @if(session('error'))
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">{{ session('error') }}</div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST" class="mt-10 grid gap-10 lg:grid-cols-2 lg:gap-12">
            @csrf

            <div class="rounded-lg border border-border bg-white p-6 shadow-card lg:p-8">
                <h2 class="heading-3 text-content-primary">Your details</h2>
                <div class="mt-4 space-y-4">
                    <div>
                        <label for="name" class="body-sm mb-1.5 block font-medium text-content-primary">Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required class="input-field">
                        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="body-sm mb-1.5 block font-medium text-content-primary">Phone</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required class="input-field">
                        @error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="body-sm mb-1.5 block font-medium text-content-primary">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required class="input-field">
                        @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="address" class="body-sm mb-1.5 block font-medium text-content-primary">Address</label>
                        <textarea name="address" id="address" rows="3" required class="input-field">{{ old('address') }}</textarea>
                        @error('address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="city" class="body-sm mb-1.5 block font-medium text-content-primary">City</label>
                            <input type="text" name="city" id="city" value="{{ old('city') }}" required class="input-field">
                            @error('city')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="state" class="body-sm mb-1.5 block font-medium text-content-primary">State</label>
                            <input type="text" name="state" id="state" value="{{ old('state') }}" required class="input-field">
                            @error('state')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="pincode" class="body-sm mb-1.5 block font-medium text-content-primary">Pincode</label>
                            <input type="text" name="pincode" id="pincode" value="{{ old('pincode') }}" required class="input-field">
                            @error('pincode')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-border bg-white p-8 shadow-card lg:p-10">
                <h2 class="text-lg font-semibold tracking-tight text-content-primary">Order summary</h2>
                <ul class="mt-6 divide-y divide-border">
                    @foreach ($rows as $row)
                        <li class="flex justify-between py-3 text-sm">
                            <span class="text-content-secondary">{{ $row->product->name }} x {{ $row->quantity }}</span>
                            <span class="font-medium text-accent-500">₹{{ number_format($row->subtotal, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-6 flex justify-between border-t border-border pt-5 text-lg font-bold text-content-primary">
                    Total <span class="text-accent-500">₹{{ number_format($total, 2) }}</span>
                </p>
                <button type="submit" class="btn-primary btn-lg mt-6 w-full shadow-sm">Place order</button>
                <a href="{{ route('cart.index') }}" class="mt-3 block text-center text-sm font-medium text-content-secondary transition hover:text-accent-500">Back to cart</a>
            </div>
        </form>
    </div>
@endsection
