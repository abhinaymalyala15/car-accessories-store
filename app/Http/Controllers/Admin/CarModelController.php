<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarModelRequest;
use App\Http\Requests\UpdateCarModelRequest;
use App\Models\CarModel;
use App\Services\CarModelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CarModelController extends Controller
{
    public function __construct(
        protected CarModelService $carModelService
    ) {}

    public function index(): View
    {
        $carModels = $this->carModelService->getPaginatedCarModels();

        return view('admin.car-models.index', compact('carModels'));
    }

    public function create(): View
    {
        $brands = $this->carModelService->getBrandsForSelect();

        return view('admin.car-models.create', compact('brands'));
    }

    public function store(StoreCarModelRequest $request): RedirectResponse
    {
        $this->carModelService->createCarModel($request->validated());

        return redirect()
            ->route('admin.car-models.index')
            ->with('success', 'Car model created successfully.');
    }

    public function edit(CarModel $carModel): View
    {
        $brands = $this->carModelService->getBrandsForSelect();

        return view('admin.car-models.edit', compact('carModel', 'brands'));
    }

    public function update(UpdateCarModelRequest $request, CarModel $carModel): RedirectResponse
    {
        $this->carModelService->updateCarModel($carModel, $request->validated());

        return redirect()
            ->route('admin.car-models.index')
            ->with('success', 'Car model updated successfully.');
    }

    public function destroy(CarModel $carModel): RedirectResponse
    {
        $this->carModelService->deleteCarModel($carModel);

        return redirect()
            ->route('admin.car-models.index')
            ->with('success', 'Car model deleted successfully.');
    }
}
