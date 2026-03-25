@extends('admin.layouts.dashboard')

@section('title', 'Orders')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-2xl font-bold text-slate-800">Orders</h2>
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">Customer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">Total</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
                @forelse ($orders as $order)
                    <tr class="hover:bg-slate-50">
                        <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-slate-900">{{ $order->id }}</td>
                        <td class="px-4 py-3 text-sm text-slate-900">{{ $order->name }}<br><span class="text-slate-500">{{ $order->email }}</span></td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-slate-900">₹{{ number_format($order->total_amount, 2) }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium
                                @if($order->status === 'delivered') bg-emerald-100 text-emerald-800
                                @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                @elseif($order->status === 'shipped' || $order->status === 'processing') bg-blue-100 text-blue-800
                                @else bg-slate-100 text-slate-800 @endif
                            ">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-accent-600 hover:text-accent-700">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $orders->links() }}</div>
@endsection
