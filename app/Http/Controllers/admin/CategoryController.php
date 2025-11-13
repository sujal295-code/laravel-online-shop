<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use App\Models\Category;
use App\Models\TempImage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;
use Exception;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories
     */
    public function index(Request $request)
    {
        $categories = Category::latest();

        if (!empty($request->get('keyword'))) {
            $categories->where('name', 'like', '%' . $request->get('keyword') . '%');
        }

        $categories = $categories->paginate(10);

        return view('admin.category.list', compact('categories'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a new category
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'slug' => 'required|unique:categories,slug',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        $category = new Category();
        $category->name = $request->name;
        $category->slug = $request->slug;
        $category->status = $request->status ?? 0;
        $category->showHome = $request->showHome ?? 0;
        $category->image = 'no-image.png';
        $category->save();

        // Process uploaded temp image if exists
        if (!empty($request->image_id)) {
            $this->processImage($request->image_id, $category);
        }

        return response()->json([
            'status' => true,
            'message' => 'Category created successfully.'
        ]);
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return redirect()->route('categories.index')->with('error', 'Category not found.');
        }

        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update category
     */
    public function update(Request $request, $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'status' => false,
                'notFound' => true,
                'message' => 'Category not found.'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'slug' => 'required|unique:categories,slug,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        $category->name = $request->name;
        $category->slug = $request->slug;
        $category->status = $request->status ?? 0;
        $category->showHome = $request->showHome ?? 0;
        $category->save();

        // Handle new image upload if exists
        if (!empty($request->image_id)) {
            $this->processImage($request->image_id, $category);
        }

        return response()->json([
            'status' => true,
            'message' => 'Category updated successfully.'
        ]);
    }

    /**
     * Delete a category
     */
    public function destroy(Request $request, $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'status' => false,
                'message' => 'Category not found.'
            ]);
        }

        // Delete associated images
        $this->deleteImages($category->image);

        $category->delete();

        return response()->json([
            'status' => true,
            'message' => 'Category deleted successfully.'
        ]);
    }

    /**
     * Process and move category image from temp to uploads
     */
    private function processImage($imageId, $category)
    {
        $tempImage = TempImage::find($imageId);

        if (!$tempImage) {
            return false;
        }

        $sourcePath = public_path('temp/' . $tempImage->name);
        if (!File::exists($sourcePath)) {
            return false;
        }

        $extension = pathinfo($tempImage->name, PATHINFO_EXTENSION);
        $newImageName = $category->id . '.' . $extension;

        $uploadPath = public_path('uploads/category/');
        $thumbPath = public_path('uploads/category/thumb/');

        // Ensure directories exist
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        if (!File::exists($thumbPath)) {
            File::makeDirectory($thumbPath, 0755, true);
        }

        try {
            // Copy image to main uploads
            File::copy($sourcePath, $uploadPath . $newImageName);

            // Generate thumbnail
            $manager = new ImageManager(new Driver());
            $image = $manager->read($sourcePath);
            $image->cover(450, 600)->save($thumbPath . $newImageName);

            // Delete old image if not default
            if ($category->image !== 'no-image.png') {
                $this->deleteImages($category->image);
            }

            // Update DB
            $category->image = $newImageName;
            $category->save();

            // Clean temp
            File::delete($sourcePath);
            $tempImage->delete();

            return true;

        } catch (Exception $e) {
            \Log::error('Image Processing Failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete image files (main + thumb)
     */
    private function deleteImages($imageName)
    {
        if (!$imageName || $imageName === 'no-image.png') {
            return;
        }

        $mainImage = public_path('uploads/category/' . $imageName);
        $thumbImage = public_path('uploads/category/thumb/' . $imageName);

        if (File::exists($mainImage)) {
            File::delete($mainImage);
        }

        if (File::exists($thumbImage)) {
            File::delete($thumbImage);
        }
    }
}
