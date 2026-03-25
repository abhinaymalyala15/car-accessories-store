@extends('admin.layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8">
        <p class="text-slate-600">Welcome back, {{ auth()->guard('admin')->user()->name }}.</p>
    </div>

    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('admin.orders.index') }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-accent-200 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Orders</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">{{ $ordersCount ?? 0 }}</p>
                </div>
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-accent-100 text-accent-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                </span>
            </div>
        </a>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Revenue (all time)</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">₹{{ number_format($revenue ?? 0, 0) }}</p>
                </div>
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </span>
            </div>
        </div>
        <a href="{{ route('admin.products.index') }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-accent-200 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Low stock (≤5)</p>
                    <p class="mt-1 text-2xl font-bold {{ ($lowStockCount ?? 0) > 0 ? 'text-amber-600' : 'text-slate-900' }}">{{ $lowStockCount ?? 0 }}</p>
                </div>
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </span>
            </div>
        </a>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Pending orders</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">{{ $pendingOrdersCount ?? 0 }}</p>
                </div>
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </span>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <h2 class="font-semibold text-slate-800">Recent orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-accent-600 hover:text-accent-700">View all →</a>
        </div>
        @if(isset($recentOrders) && $recentOrders->isNotEmpty())
            <ul class="divide-y divide-slate-200">
                @foreach($recentOrders as $o)
                    <li class="flex items-center justify-between px-6 py-4 transition hover:bg-slate-50">
                        <div>
                            <span class="font-medium text-slate-900">#{{ $o->id }}</span>
                            <span class="text-slate-600"> – {{ $o->name }}</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-medium text-slate-900">₹{{ number_format($o->total_amount, 2) }}</span>
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium
                                @if($o->status === 'delivered') bg-emerald-100 text-emerald-800
                                @elseif($o->status === 'cancelled') bg-red-100 text-red-800
                                @else bg-slate-100 text-slate-800 @endif
                            ">{{ ucfirst($o->status) }}</span>
                            <a href="{{ route('admin.orders.show', $o) }}" class="text-sm font-medium text-accent-600 hover:text-accent-700">View</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="px-6 py-12 text-center text-sm text-slate-500">No orders yet.</div>
        @endif
    </div>
@endsection
