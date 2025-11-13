<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
     protected $fillable = [
        'subtotal',
        'shipping',
        'grand_total',
        'discount',
        'coupon_code_id',
        'coupon_code',
        'payment_status',
        'status',
        'user_id',
        'first_name',
        'last_name',
        'email',
        'mobile',
        'address',
        'apartment',
        'state',
        'city',
        'zip',
        'notes',
        'country_id',
    ];

    public function item() {
        return $this->hasMany(OrderItem::class);
    }
}
