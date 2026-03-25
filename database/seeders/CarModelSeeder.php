<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\CarModel;
use Illuminate\Database\Seeder;

class CarModelSeeder extends Seeder
{
    public function run(): void
    {
        $brands = Brand::all();
        if ($brands->isEmpty()) {
            return;
        }

        $models = [
            ['model_name' => 'Civic', 'year' => 2022],
            ['model_name' => 'Accord', 'year' => 2023],
            ['model_name' => 'Camry', 'year' => 2022],
            ['model_name' => 'Corolla', 'year' => 2023],
            ['model_name' => 'F-150', 'year' => 2022],
        ];

        foreach ($models as $index => $data) {
            CarModel::create([
                'brand_id' => $brands[$index % $brands->count()]->id,
                'model_name' => $data['model_name'],
                'year' => $data['year'],
                'status' => 'active',
            ]);
        }
    }
}
