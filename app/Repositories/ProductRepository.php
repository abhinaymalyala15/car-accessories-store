<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository
{
    public function __construct(
        protected Product $model
    ) {}

    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['category', 'images'])->orderBy('name')->paginate($perPage);
    }

    public function findById(int $id): ?Product
    {
        return $this->model->with(['category', 'images', 'carModels'])->find($id);
    }

    public function findBySlug(string $slug): ?Product
    {
        return $this->model->where('slug', $slug)->first();
    }

    public function create(array $data): Product
    {
        return $this->model->create($data);
    }

    public function update(Product $product, array $data): bool
    {
        return $product->update($data);
    }

    public function delete(Product $product): bool
    {
        return $product->delete();
    }
}
