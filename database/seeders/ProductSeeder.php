<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Brand;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 1; $i <= 100; $i++) {
            Product::create([
                'title' => $faker->sentence(3),  // Product title
                'slug' => $faker->unique()->slug, // Unique slug
                'description' => $faker->paragraph, // Product description
                'price' => $faker->randomFloat(2, 100, 5000), // Price
                'compare_price' => $faker->randomFloat(2, 100, 6000), // Compare price
                'category_id' => Category::inRandomOrder()->first()->id, // Random category
                'sub_category_id' => SubCategory::inRandomOrder()->first()->id, // Random subcategory
                'brand_id' => Brand::inRandomOrder()->first()->id, // Random brand
                'is_featured' => $faker->randomElement(['yes', 'no']),
                'sku' => strtoupper($faker->bothify('SKU-####')), // Random SKU
                'barcode' => $faker->ean13, // Fake barcode
                'track_qty' => 'yes',
                'qty' => $faker->numberBetween(1, 50), // Stock qty
                'status' => 1,
            ]);
        }
    }
}
