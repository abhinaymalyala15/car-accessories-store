<?php

namespace App\Services;

use App\Models\CarModel;
use App\Repositories\BrandRepository;
use App\Repositories\CarModelRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class CarModelService
{
    public function __construct(
        protected CarModelRepository $carModelRepository,
        protected BrandRepository $brandRepository
    ) {}

    public function getPaginatedCarModels(int $perPage = 15): LengthAwarePaginator
    {
        return $this->carModelRepository->getPaginated($perPage);
    }

    public function getCarModelById(int $id): ?CarModel
    {
        return $this->carModelRepository->findById($id);
    }

    public function getBrandsForSelect(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->brandRepository->getAll();
    }

    public function createCarModel(array $data): CarModel
    {
        return $this->carModelRepository->create($data);
    }

    public function updateCarModel(CarModel $carModel, array $data): bool
    {
        return $this->carModelRepository->update($carModel, $data);
    }

    public function deleteCarModel(CarModel $carModel): bool
    {
        return $this->carModelRepository->delete($carModel);
    }
}
