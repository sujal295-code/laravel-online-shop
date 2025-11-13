<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductRating extends Model
{
    use HasFactory;
    protected $fillable = ['product_id', 'username', 'email', 'rating', 'comment'];

  public function user()
{
    return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
}

public function product()
{
    return $this->belongsTo(Product::class, 'product_id');
}


}
