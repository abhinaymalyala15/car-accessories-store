<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Interior Accessories', 'status' => 'active'],
            ['name' => 'Exterior Accessories', 'status' => 'active'],
            ['name' => 'Lighting', 'status' => 'active'],
            ['name' => 'Car Care', 'status' => 'active'],
            ['name' => 'Floor Mats', 'status' => 'active'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'image' => null,
                'status' => $cat['status'],
            ]);
        }
    }
}
