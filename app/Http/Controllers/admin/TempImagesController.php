<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class TempImagesController extends Controller
{
    public function create(Request $request)
    {
        try {
            if (!$request->hasFile('image')) {
                return response()->json([
                    'status' => false,
                    'message' => 'No image file provided'
                ], 422);
            }

            $request->validate([
                'image' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:10240'
            ]);

            $image = $request->file('image');
            $ext = $image->getClientOriginalExtension();

            $tempPath = public_path('temp');
            $thumbPath = public_path('temp/thumb');

            if (!file_exists($tempPath)) mkdir($tempPath, 0755, true);
            if (!file_exists($thumbPath)) mkdir($thumbPath, 0755, true);

            $tempImage = new TempImage();
            $tempImage->name = 'temp';
            $tempImage->save();

            $finalName = $tempImage->id . '-' . time() . '.' . $ext;
            $image->move($tempPath, $finalName);

            $tempImage->name = $finalName;
            $tempImage->save();

            // ✅ Create thumbnail
            $manager = new ImageManager(new Driver());
            $img = $manager->read($tempPath . '/' . $finalName);
            $img->cover(300, 275); // Exact 300x275 thumbnail
            $img->save($thumbPath . '/' . $finalName);

            return response()->json([
                'status' => true,
                'image_id' => $tempImage->id,
                'ImagePath' => asset('temp/' . $finalName),
                'ThumbPath' => asset('temp/thumb/' . $finalName),
                'message' => 'Image uploaded successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }
}