<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CarModel;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount(['products' => fn ($q) => $q->where('status', 'active')])
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $brands = Brand::where('status', 'active')->orderBy('name')->get();

        $carModels = CarModel::with('brand')
            ->where('status', 'active')
            ->orderBy('model_name')
            ->orderBy('year', 'desc')
            ->get();

        $query = Product::with(['images', 'category'])
            ->where('status', 'active');

        if ($request->filled('q')) {
            $term = $request->q;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', '%' . $term . '%')
                    ->orWhere('description', 'like', '%' . $term . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('brand')) {
            $query->whereHas('carModels', fn ($q) => $q->where('brand_id', $request->brand));
        }

        if ($request->filled('car_model')) {
            $query->whereHas('carModels', fn ($q) => $q->where('car_models.id', $request->car_model));
        }

        if ($request->filled('min_price') && is_numeric($request->min_price)) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price') && is_numeric($request->max_price)) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('stock') && $request->stock === 'in_stock') {
            $query->where('stock', '>', 0);
        }

        switch ($request->get('sort', 'newest')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'best_selling':
                $query->latest();
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        return view('frontend.shop.index', compact('categories', 'brands', 'carModels', 'products'));
    }
}
