<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DiscountCouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            DB::table('discount_coupons')->insert([
                'code' => strtoupper(Str::random(8)),
                'name' => 'Coupon ' . $i,
                'type' => $i % 2 == 0 ? 'percent' : 'fixed',
                'discount_amount' => $i % 2 == 0 ? rand(5, 50) : rand(50, 500),
                'starts_at' => Carbon::now()->subDays(rand(1, 10)),
                'expires_at' => Carbon::now()->addDays(rand(5, 30)),
                'status' => rand(0, 1),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
