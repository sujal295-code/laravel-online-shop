<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\TempImage;
use App\Models\SubCategoryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SubCategoryController extends Controller
{
   public function index(Request $request)
{
    $query = SubCategory::with('category');

    if (!empty($request->keyword)) {
        $query->where('name', 'like', '%'.$request->keyword.'%');
    }

    $subCategories = $query->orderBy('id', 'desc')->paginate(10);

    return view('admin.sub_category.index', compact('subCategories'));
}


    public function create()
    {
        $categories = Category::orderBy('name','asc')->get();
        return view('admin.sub_category.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:sub_categories,slug',
        ]);

        $subCategory = new SubCategory();
        $subCategory->category_id = $request->category_id;
        $subCategory->name = $request->name;
        $subCategory->slug = $request->slug;
        $subCategory->status = $request->status;
        $subCategory->save();

        if ($request->image_id) {
            $tempImage = TempImage::find($request->image_id);
            if ($tempImage) {
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);
                $newImageName = 'subcategory-' . $subCategory->id . '.' . $ext;
                $oldPath = public_path('/uploads/temp/' . $tempImage->name);
                $newPath = public_path('/uploads/subcategory/' . $newImageName);
                File::copy($oldPath, $newPath);

                SubCategoryImage::create([
                    'sub_category_id' => $subCategory->id,
                    'image' => $newImageName
                ]);
            }
        }

        return response()->json(['status' => true, 'message' => 'Subcategory created successfully!']);
    }

    public function edit(SubCategory $subCategory)
    {
        $categories = Category::orderBy('name','asc')->get();
        return view('admin.sub_category.edit', compact('subCategory','categories'));
    }

    public function update(Request $request, SubCategory $subCategory)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:sub_categories,slug,' . $subCategory->id,
        ]);

        $subCategory->category_id = $request->category_id;
        $subCategory->name = $request->name;
        $subCategory->slug = $request->slug;
        $subCategory->status = $request->status;
        $subCategory->save();

        return response()->json(['status' => true, 'message' => 'Subcategory updated successfully!']);
    }

    public function destroy(SubCategory $subCategory)
    {
        $subCategory->delete();
        return response()->json(['status' => true, 'message' => 'Subcategory deleted successfully!']);
    }
}
