<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CarModel;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        $carModels = CarModel::all();
        if ($categories->isEmpty()) {
            return;
        }

        $products = [
            [
                'name' => 'Premium Car Floor Mats',
                'description' => 'Heavy-duty rubber floor mats for all-weather protection.',
                'price' => 89.99,
                'stock' => 50,
                'category_index' => 4,
            ],
            [
                'name' => 'LED Interior Light Kit',
                'description' => 'Plug-and-play LED interior lighting kit with multiple colors.',
                'price' => 45.00,
                'stock' => 100,
                'category_index' => 2,
            ],
            [
                'name' => 'Car Wax & Polish',
                'description' => 'Professional-grade car wax for a lasting shine.',
                'price' => 24.99,
                'stock' => 200,
                'category_index' => 3,
            ],
            [
                'name' => 'Universal Phone Holder',
                'description' => 'Dashboard mount phone holder with adjustable grip.',
                'price' => 19.99,
                'stock' => 150,
                'category_index' => 0,
            ],
            [
                'name' => 'Chrome Door Handle Covers',
                'description' => 'Set of 4 exterior chrome door handle covers.',
                'price' => 34.99,
                'stock' => 75,
                'category_index' => 1,
            ],
        ];

        foreach ($products as $p) {
            $category = $categories[min($p['category_index'], $categories->count() - 1)];
            $product = Product::create([
                'category_id' => $category->id,
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'description' => $p['description'],
                'price' => $p['price'],
                'stock' => $p['stock'],
                'status' => 'active',
            ]);

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => 'products/placeholder-' . $product->id . '.jpg',
            ]);

            ProductVariant::create([
                'product_id' => $product->id,
                'variant_name' => 'Color',
                'variant_value' => 'Black',
            ]);

            if ($carModels->isNotEmpty()) {
                $product->carModels()->attach($carModels->random(min(2, $carModels->count()))->pluck('id'));
            }
        }
    }
}
