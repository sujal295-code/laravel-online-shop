<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductImage;
use App\Models\Product;
use App\Models\TempImage;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProductImageController extends Controller
{
    /**
     * Upload and save product image
     */
    public function update(Request $request)
    {
        // Validate incoming request
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'temp_image_id' => 'required|integer|exists:temp_images,id',
        ]);

        $tempImageInfo = TempImage::find($request->temp_image_id);

        if (!$tempImageInfo) {
            return response()->json([
                'status' => false,
                'message' => 'Temporary image not found.',
            ]);
        }

        // Define source path (temp folder)
        $sourcePath = public_path('temp/' . $tempImageInfo->name);

        if (!File::exists($sourcePath)) {
            return response()->json([
                'status' => false,
                'message' => 'Source image file not found.',
            ]);
        }

        // Create new ProductImage record
        $productImage = new ProductImage();
        $productImage->product_id = $request->product_id;
        $productImage->image = '';
        $productImage->save();

        // Generate new image name
        $ext = pathinfo($tempImageInfo->name, PATHINFO_EXTENSION);
        $imageName = $request->product_id . '-' . $productImage->id . '-' . time() . '.' . $ext;

        // Update DB record with new name
        $productImage->image = $imageName;
        $productImage->save();

        // Ensure destination directories exist
        File::ensureDirectoryExists(public_path('uploads/product/large'));
        File::ensureDirectoryExists(public_path('uploads/product/small'));

        // Initialize Intervention Image
        $manager = new ImageManager(new Driver());
        $image = $manager->read($sourcePath);

        // Large image (1400px width max)
        $largePath = public_path('uploads/product/large/' . $imageName);
        $imageLarge = clone $image;
        $imageLarge->scaleDown(1400);
        $imageLarge->save($largePath);

        // Small thumbnail (300x300 cropped)
        $smallPath = public_path('uploads/product/small/' . $imageName);
        $imageSmall = clone $image;
        $imageSmall->cover(300, 300);
        $imageSmall->save($smallPath);

        // Delete temporary files
        File::delete($sourcePath);
        File::delete(public_path('temp/thumb/' . $tempImageInfo->name));
        $tempImageInfo->delete();

        return response()->json([
            'status' => true,
            'image_id' => $productImage->id,
            'imagePath' => asset('uploads/product/small/' . $imageName),
            'message' => 'Image uploaded and saved successfully.',
        ]);
    }

    /**
     * Delete product image
     */
    public function destroy(Request $request)
    {
        // Validate request
        $request->validate([
            'id' => 'required|integer|exists:product_images,id',
        ]);

        $productImage = ProductImage::find($request->id);

        if (!$productImage) {
            return response()->json([
                'status' => false,
                'message' => 'Image not found.',
            ]);
        }

        // Delete physical image files
        File::delete(public_path('uploads/product/large/' . $productImage->image));
        File::delete(public_path('uploads/product/small/' . $productImage->image));

        // Delete database record
        $productImage->delete();

        return response()->json([
            'status' => true,
            'message' => 'Image deleted successfully.',
        ]);
    }
}
