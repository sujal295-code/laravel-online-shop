<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\SubCategory;
use App\Models\Category;
use Faker\Factory as Faker;

class SubCategorySeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $categories = Category::all();

        for ($i = 1; $i <= 30; $i++) {
           SubCategory::create([
                'name' => $faker->unique()->word,
                'slug' => $faker->unique()->slug,
                'category_id' => Category::inRandomOrder()->first()->id,
                'status' => 1,  
            ]);

        }
    }
}

