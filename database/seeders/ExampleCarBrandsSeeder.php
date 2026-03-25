<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\CarModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ExampleCarBrandsSeeder extends Seeder
{
    public function run(): void
    {
        $hyundai = Brand::firstOrCreate(
            ['slug' => 'hyundai'],
            ['name' => 'Hyundai', 'status' => 'active']
        );
        foreach (['Creta', 'Venue', 'i20'] as $modelName) {
            CarModel::firstOrCreate(
                ['brand_id' => $hyundai->id, 'model_name' => $modelName],
                ['year' => (int) date('Y'), 'status' => 'active']
            );
        }

        $toyota = Brand::firstOrCreate(
            ['slug' => 'toyota'],
            ['name' => 'Toyota', 'status' => 'active']
        );
        foreach (['Fortuner', 'Innova'] as $modelName) {
            CarModel::firstOrCreate(
                ['brand_id' => $toyota->id, 'model_name' => $modelName],
                ['year' => (int) date('Y'), 'status' => 'active']
            );
        }
    }
}
