<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\CategoryRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class CategoryService
{
    public function __construct(
        protected CategoryRepository $categoryRepository
    ) {}

    public function getPaginatedCategories(int $perPage = 15): LengthAwarePaginator
    {
        return $this->categoryRepository->getPaginated($perPage);
    }

    public function getCategoryById(int $id): ?Category
    {
        return $this->categoryRepository->findById($id);
    }

    public function createCategory(array $data, ?UploadedFile $image = null): Category
    {
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        if ($image) {
            $data['image'] = $this->storeImage($image);
        }
        return $this->categoryRepository->create($data);
    }

    public function updateCategory(Category $category, array $data, ?UploadedFile $image = null): bool
    {
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        if ($image) {
            $this->deleteImage($category->image);
            $data['image'] = $this->storeImage($image);
        }
        return $this->categoryRepository->update($category, $data);
    }

    public function deleteCategory(Category $category): bool
    {
        $this->deleteImage($category->image);
        return $this->categoryRepository->delete($category);
    }

    protected function storeImage(UploadedFile $file): string
    {
        return $file->store('categories', 'public');
    }

    protected function deleteImage(?string $path): void
    {
        if ($path && \Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
        }
    }
}
