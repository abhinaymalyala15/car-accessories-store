<?php

namespace App\Services;

use App\Models\Brand;
use App\Repositories\BrandRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class BrandService
{
    public function __construct(
        protected BrandRepository $brandRepository
    ) {}

    public function getPaginatedBrands(int $perPage = 15): LengthAwarePaginator
    {
        return $this->brandRepository->getPaginated($perPage);
    }

    public function getAllBrands(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->brandRepository->getAll();
    }

    public function getBrandById(int $id): ?Brand
    {
        return $this->brandRepository->findById($id);
    }

    public function createBrand(array $data): Brand
    {
        return $this->brandRepository->create($data);
    }

    public function updateBrand(Brand $brand, array $data): bool
    {
        return $this->brandRepository->update($brand, $data);
    }

    public function deleteBrand(Brand $brand): bool
    {
        return $this->brandRepository->delete($brand);
    }
}
