@extends('admin.layouts.dashboard')

@section('title', 'Order #' . $order->id)

@section('breadcrumb')
    <nav class="flex text-sm text-slate-500">
        <a href="{{ route('admin.orders.index') }}" class="hover:text-accent-600">Orders</a>
        <span class="mx-2">/</span>
        <span class="text-slate-800">#{{ $order->id }}</span>
    </nav>
@endsection

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-slate-600">{{ $order->created_at->format('d M Y H:i') }}</p>
        <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-accent-600 hover:text-accent-700">← Back to orders</a>
    </div>

    <div class="space-y-6">
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-sm font-semibold uppercase text-slate-500">Customer & delivery</h3>
                    <dl class="mt-3 grid gap-2 sm:grid-cols-2">
                        <div><dt class="text-xs text-slate-500">Name</dt><dd class="font-medium text-slate-900">{{ $order->name }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Email</dt><dd class="text-slate-900">{{ $order->email }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Phone</dt><dd class="text-slate-900">{{ $order->phone }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Address</dt><dd class="text-slate-900">{{ $order->address }}, {{ $order->city }}, {{ $order->state }} – {{ $order->pincode }}</dd></div>
                    </dl>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
                        <h3 class="text-sm font-semibold uppercase text-slate-500">Items</h3>
                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <label for="status" class="text-sm text-slate-600">Status:</label>
                            <select name="status" id="status" onchange="this.form.submit()" class="rounded-xl border border-slate-300 px-3 py-1.5 text-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </form>
                    </div>
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-slate-600">Product</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold text-slate-600">Qty</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold text-slate-600">Price</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold text-slate-600">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $item->product->name ?? 'Product' }}</td>
                                    <td class="px-4 py-3 text-right text-sm text-slate-600">{{ $item->quantity }}</td>
                                    <td class="px-4 py-3 text-right text-sm text-slate-600">₹{{ number_format($item->price, 2) }}</td>
                                    <td class="px-4 py-3 text-right text-sm font-medium text-slate-900">₹{{ number_format($item->quantity * $item->price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <p class="mt-4 flex justify-end border-t border-slate-200 pt-4 text-lg font-bold text-slate-900">Total: ₹{{ number_format($order->total_amount, 2) }}</p>
                </div>
            </div>
@endsection
