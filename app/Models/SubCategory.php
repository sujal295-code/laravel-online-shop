<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    use HasFactory;

    protected $table = 'sub_categories';

   protected $fillable = [
    'name',
    'slug',
    'category_id',
    'status',
    'image_id',
];


    protected $casts = [
        'show_home' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
