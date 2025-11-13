<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use Faker\Factory as Faker;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 1; $i <= 10; $i++) {
            Brand::create([
                'name' => $faker->unique()->company,
                'slug' => $faker->unique()->slug,
                'status' => 1,
            ]);
        }
    }
}

