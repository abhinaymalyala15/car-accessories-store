<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Repositories\CarModelRepository;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService,
        protected CarModelRepository $carModelRepository
    ) {}


    public function index(): View
    {
        $products = $this->productService->getPaginatedProducts();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = $this->productService->getCategoriesForSelect();
        $carModels = $this->carModelRepository->getAll();

        return view('admin.products.create', compact('categories', 'carModels'));
    }


    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->productService->createProduct(
            $request->safe()->except(['images', 'car_model_ids']),
            $request->file('images', []),
            $request->validated('car_model_ids') ?? []
        );

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'carModels', 'category']);
        $categories = $this->productService->getCategoriesForSelect();
        $carModels = $this->carModelRepository->getAll();

        return view('admin.products.edit', compact('product', 'categories', 'carModels'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->productService->updateProduct(
            $product,
            $request->safe()->except(['images', 'car_model_ids', 'remove_image_ids']),
            $request->file('images', []),
            $request->validated('car_model_ids', []),
            $request->validated('remove_image_ids', [])
        );

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->productService->deleteProduct($product);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
