@extends('admin.layouts.dashboard')

@section('title', 'Products')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-2xl font-bold text-slate-800">Products</h2>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center rounded-xl bg-accent-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-accent-500">Add Product</a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">Category</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">Price</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">Stock</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">Images</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
                @forelse ($products as $product)
                    <tr class="hover:bg-slate-50">
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-900">{{ $product->id }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $product->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">{{ $product->category->name ?? '—' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-900">₹{{ number_format($product->price, 2) }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm {{ $product->stock <= 5 ? 'font-medium text-amber-600' : 'text-slate-900' }}">{{ $product->stock }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">{{ $product->images->count() }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $product->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-800' }}">{{ $product->status }}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                            <a href="{{ route('admin.products.edit', $product) }}" class="font-medium text-accent-600 hover:text-accent-700">Edit</a>
                            <span class="mx-2 text-slate-300">|</span>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:text-red-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-sm text-slate-500">No products yet. <a href="{{ route('admin.products.create') }}" class="text-accent-600 hover:underline">Add one</a>.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if ($products->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
