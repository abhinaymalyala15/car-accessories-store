<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        protected ProductRepository $productRepository,
        protected CategoryRepository $categoryRepository
    ) {}

    public function getPaginatedProducts(int $perPage = 15): LengthAwarePaginator
    {
        return $this->productRepository->getPaginated($perPage);
    }

    public function getProductById(int $id): ?Product
    {
        return $this->productRepository->findById($id);
    }

    public function getCategoriesForSelect(): Collection
    {
        return $this->categoryRepository->getAll();
    }

    public function createProduct(array $data, array $images = [], array $carModelIds = []): Product
    {
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $product = $this->productRepository->create($data);

        foreach ($images as $file) {
            if ($file instanceof UploadedFile) {
                $path = $file->store('products', 'public');
                $product->images()->create(['image_path' => $path]);
            }
        }

        if (! empty($carModelIds)) {
            $product->carModels()->sync($carModelIds);
        }

        return $product;
    }

    public function updateProduct(Product $product, array $data, array $newImages = [], ?array $carModelIds = null, array $removeImageIds = []): bool
    {
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $this->productRepository->update($product, $data);

        foreach ($removeImageIds as $imageId) {
            $image = $product->images()->find($imageId);
            if ($image) {
                $this->deleteImageFile($image->image_path);
                $image->delete();
            }
        }

        foreach ($newImages as $file) {
            if ($file instanceof UploadedFile) {
                $path = $file->store('products', 'public');
                $product->images()->create(['image_path' => $path]);
            }
        }

        if ($carModelIds !== null) {
            $product->carModels()->sync($carModelIds);
        }

        return true;
    }

    public function deleteProduct(Product $product): bool
    {
        foreach ($product->images as $image) {
            $this->deleteImageFile($image->image_path);
        }
        $product->carModels()->detach();

        return $this->productRepository->delete($product);
    }

    protected function deleteImageFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
