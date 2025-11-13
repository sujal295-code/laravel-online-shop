<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('discount_coupons', function (Blueprint $table) {
            $table->id();

            //the discount coupon code
            $table->string('code');

            //the human redable discount coupon code name
            $table->string('name')->nullable();

            //the thedescription of the coupon - not necessary
            $table->text('description')->nullable();

            //the max user this discount coupon has
            $table->integer('max_user')->nullable();

            //how many times a user can use this coupon.
            $table->integer('max_user_user')->nullable();

            //whether or not the coupon is a percentage or a fixed price
            $table->enum('type',['percent','fixed'] )->default('fixed');

            //the amount to discount based on type
            $table->double( 'discount_amount', 10,2);

            $table->double('min_amount', 8, 2)->nullable();
            
            $table->double( 'status' )->default(1);
            //where the coupon begins
            $table->timestamp( 'starts_at')->nullable();

            //where the coupon ends
            $table->timestamp( 'expires_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discount_coupons');
    }
};
