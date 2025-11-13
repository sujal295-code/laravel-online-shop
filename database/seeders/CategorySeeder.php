<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Faker\Factory as Faker;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 1; $i <= 10; $i++) {
            Category::create([
                'name' => $faker->unique()->word,
                'slug' => $faker->unique()->slug,
                 'image' => 'default.png',
            ]);
        }
    }
}
