<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CarModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        $category = Category::where('slug', $slug)->where('status', 'active')->firstOrFail();

        $query = $category->products()->with(['images'])->where('status', 'active');

        if ($request->filled('brand')) {
            $query->whereHas('carModels', fn ($q) => $q->where('brand_id', $request->brand));
        }
        if ($request->filled('car_model')) {
            $query->whereHas('carModels', fn ($q) => $q->where('car_models.id', $request->car_model));
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->max_price);
        }
        if ($request->filled('stock') && $request->stock === 'in_stock') {
            $query->where('stock', '>', 0);
        }

        $sort = $request->get('sort', 'newest');
        match ($sort) {
            'name_asc' => $query->orderBy('name', 'asc'),
            'name_desc' => $query->orderBy('name', 'desc'),
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'best_selling' => $query->latest(),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('status', 'active')->orderBy('name')->get();
        $brands = Brand::where('status', 'active')->orderBy('name')->get();
        $carModels = CarModel::whereHas('products', fn ($q) => $q->where('category_id', $category->id))
            ->with('brand')
            ->where('status', 'active')
            ->orderBy('model_name')
            ->get();

        return view('frontend.category.show', compact('category', 'products', 'categories', 'brands', 'carModels'));
    }
}
