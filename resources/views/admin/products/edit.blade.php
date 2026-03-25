@extends('admin.layouts.dashboard')

@section('title', 'Edit Product')

@section('breadcrumb')
    <nav class="flex text-sm text-slate-500">
        <a href="{{ route('admin.products.index') }}" class="hover:text-accent-600">Products</a>
        <span class="mx-2">/</span>
        <span class="text-slate-800">Edit</span>
    </nav>
@endsection

@section('content')
    <div class="mb-6"><a href="{{ route('admin.products.index') }}" class="text-sm text-slate-600 hover:text-accent-600">← Back to products</a></div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-slate-800">Edit Product</h2>
                @if ($errors->any())
                    <div class="mt-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                        <ul class="list-disc list-inside space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-slate-700">Category *</label>
                        <select name="category_id" id="category_id" required class="mt-1 block w-full max-w-md rounded-lg border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">Name *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required class="mt-1 block w-full max-w-md rounded-lg border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                    </div>
                    <div>
                        <label for="slug" class="block text-sm font-medium text-slate-700">Slug</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $product->slug) }}" class="mt-1 block w-full max-w-md rounded-lg border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                    </div>
                    <div>
                        <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                        <textarea name="description" id="description" rows="4" class="mt-1 block w-full max-w-2xl rounded-lg border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">{{ old('description', $product->description) }}</textarea>
                    </div>
                    <div class="flex flex-wrap gap-8">
                        <div>
                            <label for="price" class="block text-sm font-medium text-slate-700">Price *</label>
                            <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required class="mt-1 block w-40 rounded-lg border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                        </div>
                        <div>
                            <label for="stock" class="block text-sm font-medium text-slate-700">Stock *</label>
                            <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" min="0" required class="mt-1 block w-40 rounded-lg border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                        </div>
                        <div>
                            <label for="status" class="block text-sm font-medium text-slate-700">Status *</label>
                            <select name="status" id="status" required class="mt-1 block w-40 rounded-lg border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                                <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Current images</label>
                        @if ($product->images->count() > 0)
                            <div class="mt-2 flex flex-wrap gap-4">
                                @foreach ($product->images as $img)
                                    <label class="flex flex-col items-center gap-1">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($img->image_path) }}" alt="" class="h-20 w-20 rounded object-cover">
                                        <input type="checkbox" name="remove_image_ids[]" value="{{ $img->id }}" class="text-red-600"> Remove
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <p class="mt-1 text-sm text-slate-500">No images yet.</p>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Add more images</label>
                        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="mt-1 block w-full max-w-md text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-accent-50 file:px-4 file:py-2 file:text-accent-700 hover:file:bg-accent-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Compatible car models</label>
                        <select name="car_model_ids[]" id="car_model_ids" multiple size="8" class="mt-1 block w-full max-w-md rounded-lg border border-slate-300 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                            @php $selectedIds = old('car_model_ids', $product->carModels->pluck('id')->toArray()); @endphp
                            @foreach ($carModels as $cm)
                                <option value="{{ $cm->id }}" {{ in_array($cm->id, $selectedIds) ? 'selected' : '' }}>{{ $cm->brand->name ?? '' }} {{ $cm->model_name }} ({{ $cm->year }})</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-slate-500">Hold Ctrl/Cmd to select multiple.</p>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="rounded-xl bg-accent-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-accent-500">Update Product</button>
                        <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                    </div>
                </form>
            </div>
@endsection
