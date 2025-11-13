<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubCategory;

class ProductSubCategoryController extends Controller
{
  
   
    public function index(Request $request)
    {
        $subCategories = SubCategory::where('category_id', $request->category_id)
            ->orderBy('name', 'ASC')
            ->get();

        return response()->json([
            'status' => true,
            'subCategories' => $subCategories
        ]);
    }

}
