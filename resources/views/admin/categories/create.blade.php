@extends('admin.layouts.dashboard')

@section('title', 'Add Category')

@section('breadcrumb')
    <nav class="flex text-sm text-slate-500">
        <a href="{{ route('admin.categories.index') }}" class="hover:text-accent-600">Categories</a>
        <span class="mx-2">/</span>
        <span class="text-slate-800">Add</span>
    </nav>
@endsection

@section('content')
    <div class="mb-6"><a href="{{ route('admin.categories.index') }}" class="text-sm text-slate-600 hover:text-accent-600">← Back to categories</a></div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-slate-800">Add Category</h2>

                @if ($errors->any())
                    <div class="mt-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               class="mt-1 block w-full max-w-md rounded-xl border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                    </div>

                    <div>
                        <label for="slug" class="block text-sm font-medium text-slate-700">Slug</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                               class="mt-1 block w-full max-w-md rounded-xl border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20"
                               placeholder="Leave blank to auto-generate from name">
                    </div>

                    <div>
                        <label for="image" class="block text-sm font-medium text-slate-700">Image</label>
                        <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                               class="mt-1 block w-full max-w-md text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-accent-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-accent-700 hover:file:bg-accent-100">
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700">Status <span class="text-red-500">*</span></label>
                        <select name="status" id="status" required
                                class="mt-1 block w-full max-w-md rounded-xl border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="rounded-xl bg-accent-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-accent-500">
                            Create Category
                        </button>
                        <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
@endsection
