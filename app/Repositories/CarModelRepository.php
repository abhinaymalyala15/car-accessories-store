<?php

namespace App\Repositories;

use App\Models\CarModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CarModelRepository
{
    public function __construct(
        protected CarModel $model
    ) {}

    public function getAll(): Collection
    {
        return $this->model->with('brand')->orderBy('model_name')->get();
    }

    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with('brand')->orderBy('model_name')->paginate($perPage);
    }

    public function findById(int $id): ?CarModel
    {
        return $this->model->with('brand')->find($id);
    }

    public function getByBrandId(int $brandId): Collection
    {
        return $this->model->where('brand_id', $brandId)->orderBy('model_name')->get();
    }

    public function create(array $data): CarModel
    {
        return $this->model->create($data);
    }

    public function update(CarModel $carModel, array $data): bool
    {
        return $carModel->update($data);
    }

    public function delete(CarModel $carModel): bool
    {
        return $carModel->delete();
    }
}
