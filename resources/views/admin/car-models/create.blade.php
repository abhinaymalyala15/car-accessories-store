@extends('admin.layouts.dashboard')

@section('title', 'Add Car Model')

@section('breadcrumb')
    <nav class="flex text-sm text-slate-500">
        <a href="{{ route('admin.car-models.index') }}" class="hover:text-accent-600">Car Models</a>
        <span class="mx-2">/</span>
        <span class="text-slate-800">Add</span>
    </nav>
@endsection

@section('content')
    <div class="mb-6"><a href="{{ route('admin.car-models.index') }}" class="text-sm text-slate-600 hover:text-accent-600">← Back to car models</a></div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-slate-800">Add Car Model</h2>
                @if ($errors->any())
                    <div class="mt-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                        <ul class="list-disc list-inside space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.car-models.store') }}" class="mt-6 space-y-6">
                    @csrf
                    <div>
                        <label for="brand_id" class="block text-sm font-medium text-slate-700">Brand *</label>
                        <select name="brand_id" id="brand_id" required class="mt-1 block w-full max-w-md rounded-lg border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                            <option value="">Select a brand</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="model_name" class="block text-sm font-medium text-slate-700">Model Name *</label>
                        <input type="text" name="model_name" id="model_name" value="{{ old('model_name') }}" required class="mt-1 block w-full max-w-md rounded-lg border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                    </div>
                    <div>
                        <label for="year" class="block text-sm font-medium text-slate-700">Year *</label>
                        <input type="number" name="year" id="year" value="{{ old('year', date('Y')) }}" min="1990" max="2030" required class="mt-1 block w-full max-w-md rounded-lg border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700">Status *</label>
                        <select name="status" id="status" required class="mt-1 block w-full max-w-md rounded-lg border border-slate-300 px-4 py-2 shadow-sm focus:border-accent-500 focus:ring-2 focus:ring-accent-500/20">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="rounded-xl bg-accent-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-accent-500">Create Car Model</button>
                        <a href="{{ route('admin.car-models.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                    </div>
                </form>
            </div>
@endsection
