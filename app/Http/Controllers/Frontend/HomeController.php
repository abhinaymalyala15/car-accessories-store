<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $brands = Brand::with(['carModels' => fn ($q) => $q->where('status', 'active')->orderBy('model_name')->orderBy('year', 'desc')])
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $vehicleData = $brands->map(fn ($b) => [
            'slug' => $b->slug,
            'name' => $b->name,
            'models' => $b->carModels->map(fn ($m) => ['id' => $m->id, 'label' => $m->model_name . ' (' . $m->year . ')'])->values()->toArray(),
        ])->values()->toArray();

        $newArrivals = Product::with(['images', 'category'])
            ->where('status', 'active')
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::where('status', 'active')->orderBy('name')->get();

        return view('frontend.home', compact('vehicleData', 'newArrivals', 'categories'));
    }
}
