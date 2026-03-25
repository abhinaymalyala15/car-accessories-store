<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CarModel;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BrowseByCarController extends Controller
{
    public function index(): View
    {
        $brands = Brand::withCount(['carModels' => fn ($q) => $q->where('status', 'active')])
            ->with(['carModels' => fn ($q) => $q->where('status', 'active')->orderBy('model_name')->orderBy('year', 'desc')])
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $vehicleData = $brands->map(fn ($b) => [
            'slug' => $b->slug,
            'name' => $b->name,
            'models' => $b->carModels->map(fn ($m) => [
                'id' => $m->id,
                'label' => $m->model_name . ' (' . $m->year . ')',
                'year' => $m->year,
            ])->values()->toArray(),
        ])->values()->toArray();

        $popularModelNames = ['Creta', 'Thar', 'Fortuner', 'Seltos', 'Swift', 'Nexon'];
        $popularCars = CarModel::with('brand')
            ->where('status', 'active')
            ->whereIn('model_name', $popularModelNames)
            ->get()
            ->unique(fn ($m) => $m->brand->name . $m->model_name)
            ->sortBy(fn ($m) => array_search($m->model_name, $popularModelNames) !== false ? array_search($m->model_name, $popularModelNames) : 99)
            ->values()
            ->take(6);

        if ($popularCars->count() < 6) {
            $ids = $popularCars->pluck('id')->toArray();
            $extra = CarModel::with('brand')
                ->where('status', 'active')
                ->when(count($ids) > 0, fn ($q) => $q->whereNotIn('id', $ids))
                ->inRandomOrder()
                ->take(6 - $popularCars->count())
                ->get();
            $popularCars = $popularCars->concat($extra)->take(6);
        }

        return view('frontend.browse-by-car.index', compact('brands', 'vehicleData', 'popularCars'));
    }

    public function brand(string $slug): View
    {
        $brand = Brand::where('slug', $slug)->where('status', 'active')->firstOrFail();
        $carModels = $brand->carModels()->where('status', 'active')->orderBy('model_name')->orderBy('year', 'desc')->get();
        return view('frontend.browse-by-car.brand', compact('brand', 'carModels'));
    }

    public function products(CarModel $carModel): View
    {
        $carModel->load('brand');
        session([
            'selected_car' => [
                'car_model_id' => $carModel->id,
                'label' => $carModel->brand->name . ' ' . $carModel->model_name,
            ],
        ]);
        $products = $carModel->products()->with(['images', 'category'])->where('products.status', 'active')->orderBy('name')->paginate(12);
        $categories = Category::where('status', 'active')->orderBy('name')->get();
        return view('frontend.browse-by-car.products', compact('carModel', 'products', 'categories'));
    }

    public function clearSelectedCar(): RedirectResponse
    {
        session()->forget('selected_car');
        return redirect()->back();
    }
}
