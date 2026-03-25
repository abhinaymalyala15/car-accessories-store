@extends('layouts.app')

@section('title', 'Order Confirmation')

@section('content')
    <div class="container-narrow section-spacing-sm">
        @if(session('success'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">{{ session('success') }}</div>
        @endif

        <div class="rounded-lg border border-border bg-white p-8 shadow-card">
            <div class="text-center">
                <h1 class="heading-1 text-content-primary">Thank you for your order</h1>
                <p class="mt-2 text-content-secondary">Order #{{ $order->id }}</p>
                <p class="body-sm mt-1 text-content-secondary">Status: <x-ui.badge-status :variant="$order->status === 'pending' ? 'warning' : ($order->status === 'completed' ? 'success' : 'default')">{{ ucfirst($order->status) }}</x-ui.badge-status></p>
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2">
                <div>
                    <h2 class="body-sm font-semibold text-content-primary">Delivery details</h2>
                    <p class="mt-2 text-content-secondary">{{ $order->name }}</p>
                    <p class="text-content-secondary">{{ $order->phone }}</p>
                    <p class="text-content-secondary">{{ $order->email }}</p>
                    <p class="mt-2 text-content-secondary">{{ $order->address }}, {{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}</p>
                </div>
                <div>
                    <h2 class="body-sm font-semibold text-content-primary">Order summary</h2>
                    <ul class="mt-2 space-y-1 text-content-secondary">
                        @foreach ($order->items as $item)
                            <li>{{ $item->product->name ?? 'Product' }} &times; {{ $item->quantity }} — <span class="text-accent-500">₹{{ number_format($item->quantity * $item->price, 2) }}</span></li>
                        @endforeach
                    </ul>
                    <p class="mt-2 font-bold text-content-primary">Total: <span class="text-accent-500">₹{{ number_format($order->total_amount, 2) }}</span></p>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('shop') }}" class="btn-primary btn-lg">Continue shopping</a>
                <a href="{{ route('home') }}" class="btn-outline-dark btn-lg">Back to home</a>
            </div>
        </div>
    </div>
@endsection
