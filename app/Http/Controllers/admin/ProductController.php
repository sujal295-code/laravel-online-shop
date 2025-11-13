<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductRating;
use App\Models\SubCategory;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('product_images')->latest('id');
        if ($request->filled('keyword')) {
            $query->where('title', 'like', '%' . $request->keyword . '%');
        }
        $products = $query->paginate(10);
        return view('admin.products.list', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name', 'ASC')->get();
        $brands = Brand::orderBy('name', 'ASC')->get();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $validator = $this->validateProduct($request);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()]);
        }

        $product = new Product();
        $this->saveProductData($product, $request);

        // Handle images
        if ($request->image_array) {
            $this->handleImages($request->image_array, $product);
        }

        return response()->json(['status' => true, 'message' => 'Product created successfully']);
    }

   public function edit($id)
{
    $product = Product::with('product_images')->findOrFail($id);

    // Get product images
    $productImages = $product->product_images;

    $subCategories = SubCategory::where('category_id', $product->category_id)->get();

    $relatedProducts = collect();
    if (!empty($product->related_products)) {
        $relatedIds = explode(',', $product->related_products);
        $relatedProducts = Product::whereIn('id', $relatedIds)->get();
    }

    $categories = Category::orderBy('name', 'ASC')->get();
    $brands = Brand::orderBy('name', 'ASC')->get();

    return view('admin.products.edit', compact(
        'categories', 'brands', 'product', 'subCategories', 'productImages', 'relatedProducts'
    ));
}


    public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:products,slug,' . $product->id,
        'price' => 'required|numeric|min:0',
        'category' => 'required|exists:categories,id',
    ]);

    // Update main product fields
    $product->update([
        'title' => $request->title,
        'slug' => $request->slug,
        'short_description' => $request->short_description,
        'description' => $request->description,
        'shipping_returns' => $request->shipping_returns,
        'price' => $request->price,
        'compare_price' => $request->compare_price,
        'sku' => $request->sku,
        'barcode' => $request->barcode,
        'track_qty' => $request->track_qty === 'yes' ? 'Yes' : 'No',
        'qty' => $request->qty ?? 0,
        'category_id' => $request->category,
        'sub_category_id' => $request->sub_category,
        'brand_id' => $request->brand,
        'is_featured' => $request->is_featured,
        'status' => $request->status,
    ]);

    // ✅ Handle product images using ImageManager
    if (!empty($request->image_array)) {
        $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
        
        foreach ($request->image_array as $temp_image_id) {
            $tempImage = TempImage::find($temp_image_id);

            if ($tempImage) {
                $ext = pathinfo($tempImage->name, PATHINFO_EXTENSION);
                $newImageName = 'product-' . uniqid() . '.' . $ext;

                $sourcePath = public_path('temp/' . $tempImage->name);
                $destPathSmall = public_path('uploads/product/small/' . $newImageName);
                $destPathLarge = public_path('uploads/product/large/' . $newImageName);

                if (file_exists($sourcePath)) {
                    // ✅ Create large image (1400px width)
                    $img = $manager->read($sourcePath);
                    $img->scale(width: 1400);
                    $img->save($destPathLarge);

                    // ✅ Create small image (300x300)
                    $img = $manager->read($sourcePath);
                    $img->cover(300, 300);
                    $img->save($destPathSmall);

                    // Save to product_images table
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $newImageName,
                    ]);

                    // Clean up temp files
                    @unlink($sourcePath);
                    if (file_exists(public_path('temp/thumb/' . $tempImage->name))) {
                        @unlink(public_path('temp/thumb/' . $tempImage->name));
                    }
                    $tempImage->delete();
                }
            }
        }
    }

    return response()->json(['status' => true, 'message' => 'Product updated successfully']);
}


   public function deleteImage($id)
{
    $image = \App\Models\ProductImage::find($id);

    if ($image) {
        $path = public_path('uploads/product/small/' . $image->image);

        if (file_exists($path)) {
            unlink($path);
        }

        $image->delete();

        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false, 'message' => 'Image not found.']);
}


    public function getProducts(Request $request)
    {
        $tempProducts = [];
        if ($request->filled('term')) {
            $products = Product::where('title', 'like', '%' . $request->term . '%')->get();
            foreach ($products as $product) {
                $tempProducts[] = ['id' => $product->id, 'text' => $product->title];
            }
        }
        return response()->json(['tags' => $tempProducts, 'status' => true]);
    }

    // ---------- Helper Methods ----------

    private function validateProduct(Request $request, $id = null)
    {
        $rules = [
            'title' => 'required',
            'slug' => 'required|unique:products,slug,' . ($id ?? ''),
            'price' => 'required|numeric',
            'sku' => 'required|unique:products,sku,' . ($id ?? ''),
            'track_qty' => 'required|in:yes,no',
            'category' => 'required|numeric',
            'is_featured' => 'required|in:yes,no',
        ];

        if ($request->track_qty === 'yes') {
            $rules['qty'] = 'required|numeric';
        }

        return Validator::make($request->all(), $rules);
    }

    private function saveProductData(Product $product, Request $request)
    {
        $product->title = $request->title;
        $product->slug = $request->slug;
        $product->short_description = $request->short_description;
        $product->description = $request->description;
        $product->shipping_returns = $request->shipping_returns;
        $product->price = $request->price;
        $product->compare_price = $request->compare_price;
        $product->sku = $request->sku;
        $product->barcode = $request->barcode;
        $product->track_qty = $request->track_qty;
        $product->qty = $request->qty;
        $product->status = $request->status;
        $product->category_id = $request->category;
        $product->sub_category_id = $request->sub_category;
        $product->brand_id = $request->brand;
        $product->is_featured = $request->is_featured;
        $product->related_products = !empty($request->related_products)
            ? implode(',', $request->related_products)
            : '';
        $product->save();

        return $product;
    }

    private function handleImages(array $imageArray, Product $product)
{
    $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());

    foreach ($imageArray as $temp_image_id) {
        $tempImageInfo = TempImage::find($temp_image_id);
        if (!$tempImageInfo) continue;

        $ext = pathinfo($tempImageInfo->name, PATHINFO_EXTENSION);
        $imageName = 'product-' . uniqid() . '.' . $ext;

        $sourcePath = public_path('temp/' . $tempImageInfo->name);
        $destLarge = public_path('uploads/product/large/' . $imageName);
        $destSmall = public_path('uploads/product/small/' . $imageName);

        if (!file_exists(public_path('uploads/product/large'))) {
            mkdir(public_path('uploads/product/large'), 0755, true);
        }
        if (!file_exists(public_path('uploads/product/small'))) {
            mkdir(public_path('uploads/product/small'), 0755, true);
        }

        if (file_exists($sourcePath)) {
            $img = $manager->read($sourcePath);
            $img->scale(width: 1400);
            $img->save($destLarge);

            $img = $manager->read($sourcePath);
            $img->cover(300, 300);
            $img->save($destSmall);

            ProductImage::create([
                'product_id' => $product->id,
                'image' => $imageName
            ]);

            @unlink($sourcePath);
            if (file_exists(public_path('temp/thumb/' . $tempImageInfo->name))) {
                @unlink(public_path('temp/thumb/' . $tempImageInfo->name));
            }
            $tempImageInfo->delete();
        } else {
            \Log::error("Source image not found: " . $sourcePath);
        }
    }
}

 public function show($slug)
{
    $product = Product::where('slug', $slug)
        ->with(['category', 'reviews.user'])
        ->firstOrFail();

    $relatedCategories = Category::where('parent_id', $product->category->parent_id)
        ->where('id', '!=', $product->category->id)
        ->take(6)
        ->get();

    return view('front.product-detail', compact('product', 'relatedCategories'));
}

public function productRatings(Request $request)
{
    $ratings = ProductRating::with('product')
        ->select('id', 'product_id', 'rating', 'comment', 'username', 'status')
        ->when($request->keyword, function($query) use ($request) {
            $query->where('comment', 'like', '%'.$request->keyword.'%');
        })
        ->orderBy('id', 'desc')
        ->paginate(10);

    return view('admin.products.rating', compact('ratings'));
}

public function changeRatingStatus(Request $request)
{
    $rating = ProductRating::find($request->id);

    if ($rating) {
        $rating->status = $request->status;
        $rating->save();

        return response()->json([
            'status' => true,
            'message' => 'Rating status updated successfully.'
        ]);
    } else {
        return response()->json([
            'status' => false,
            'message' => 'Rating not found.'
        ]);
    }
}



}
