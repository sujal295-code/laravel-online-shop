<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductRating;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShopController extends Controller
{
    /**
     * Display shop products with filters, sorting, and pagination.
     */
    public function index(Request $request, $categorySlug = null, $subCategorySlug = null)
    {
        $categorySelected = '';
        $subCategorySelected = '';
        $brandArray = [];

        // ✅ Load categories and brands
        $categories = Category::with('sub_category')
            ->where('status', 1)
            ->orderBy('name', 'ASC')
            ->take(8)
            ->get();

        $brands = Brand::where('status', 1)
            ->orderBy('name', 'ASC')
            ->get();

        // ✅ Start product query
        $products = Product::where('status', 1)->with('product_images');

        // ✅ Category filter
        if (!empty($categorySlug)) {
            $category = Category::where('slug', $categorySlug)->first();
            if ($category) {
                $products->where('category_id', $category->id);
                $categorySelected = $category->id;
            }
        }

        // ✅ Subcategory filter
        if (!empty($subCategorySlug)) {
            $subCategory = SubCategory::where('slug', $subCategorySlug)->first();
            if ($subCategory) {
                $products->where('sub_category_id', $subCategory->id);
                $subCategorySelected = $subCategory->id;
            }
        }

        // ✅ Brand filter
        if (!empty($request->brand)) {
            $brandArray = explode(',', $request->brand);
            $products->whereIn('brand_id', $brandArray);
        }

        // ✅ Price filter
        $priceMin = intval($request->price_min) ?: 0;
        $priceMax = intval($request->price_max) ?: 1000;

        if ($priceMin >= 0 && $priceMax > 0) {
            if ($priceMax == 1000) {
                $products->whereBetween('price', [$priceMin, 1000000]);
            } else {
                $products->whereBetween('price', [$priceMin, $priceMax]);
            }
        }

        // ✅ Search filter
        if (!empty($request->search)) {
            $searchTerm = trim($request->search);
            $products->where('title', 'like', "%{$searchTerm}%");
        }

        // ✅ Sorting
        $sort = $request->sort ?? 'latest';
        switch ($sort) {
            case 'price_asc':
                $products->orderBy('price', 'ASC');
                break;
            case 'price_desc':
                $products->orderBy('price', 'DESC');
                break;
            default:
                $products->orderBy('id', 'DESC');
                break;
        }

        // ✅ Pagination
        $products = $products->paginate(9)->appends($request->except('page'));

        // ✅ Data for view
        $data = [
            'categories' => $categories,
            'brands' => $brands,
            'products' => $products,
            'categorySelected' => $categorySelected,
            'subCategorySelected' => $subCategorySelected,
            'brandArray' => $brandArray,
            'priceMax' => $priceMax,
            'priceMin' => $priceMin,
            'sort' => $sort,
        ];

        return view('front.shop', $data);
    }

    /**
     * Display a single product detail page with ratings and related products.
     */
    public function product($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['product_images', 'product_ratings'])
            ->withCount('product_ratings')
            ->withSum('product_ratings', 'rating')
            ->first();

        if (!$product) {
            abort(404);
        }

        // ✅ Related products
        $relatedProducts = collect();
        if (!empty($product->related_products)) {
            $productIds = explode(',', $product->related_products);
            $relatedProducts = Product::whereIn('id', $productIds)
                ->where('status', 1)
                ->with('product_images')
                ->get();
        }

        // ✅ Rating calculation
        $avgRating = 0;
        $avgRatingPer = 0;
        if ($product->product_ratings_count > 0) {
            $avgRating = number_format(
                $product->product_ratings_sum_rating / $product->product_ratings_count,
                2
            );
            $avgRatingPer = ($avgRating * 100) / 5;
        }

        return view('front.product', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'avgRating' => $avgRating,
            'avgRatingPer' => $avgRatingPer,
        ]);
    }

    /**
     * Save product rating.
     */
    public function saveRating($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|max:100',
            'email' => 'required|email|max:100',
            'comment' => 'required|min:5|max:500',
            'rating' => 'required|numeric|min:1|max:5',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }

        // ✅ Prevent multiple ratings from same email
        $alreadyRated = ProductRating::where('email', $request->email)
            ->where('product_id', $id)
            ->exists();

        if ($alreadyRated) {
            return response()->json([
                'status' => false,
                'message' => 'You have already rated this product.',
            ]);
        }

        // ✅ Save rating
        ProductRating::create([
            'product_id' => $id,
            'username' => $request->name,
            'email' => $request->email,
            'comment' => $request->comment,
            'rating' => $request->rating,
            'status' => 0, // pending approval
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Thank you for your feedback!',
        ]);
    }
}
