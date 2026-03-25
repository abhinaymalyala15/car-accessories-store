<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'Bosch', 'status' => 'active'],
            ['name' => '3M', 'status' => 'active'],
            ['name' => 'Meguiar\'s', 'status' => 'active'],
            ['name' => 'WeatherTech', 'status' => 'active'],
            ['name' => 'Armor All', 'status' => 'active'],
        ];

        foreach ($brands as $brand) {
            Brand::create([
                'name' => $brand['name'],
                'slug' => Str::slug($brand['name']),
                'status' => $brand['status'],
            ]);
        }
    }
}
