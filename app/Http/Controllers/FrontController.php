<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactEmail;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\Page;
use App\Models\ProductRating;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;

class FrontController extends Controller
{
    /**
     * Homepage - Display featured and latest products
     */
    public function index()
    {
        // Featured products
        $featuredProducts = Product::where('is_featured', 'Yes')
            ->where('status', 1)
            ->latest()
            ->take(8)
            ->get();

        // Latest products
        $latestProducts = Product::where('status', 1)
            ->latest()
            ->take(8)
            ->get();

        return view('front.home', compact('featuredProducts', 'latestProducts'));
    }

    /**
     * Add product to wishlist (AJAX)
     */
      public function addToWishlist(Request $request)
{
    if (!Auth::check()) {
        return response()->json(['status' => false, 'message' => 'Please log in to add to wishlist.']);
    }

    $product = Product::find($request->product_id);

    if (!$product) {
        return response()->json(['status' => false, 'message' => 'Product not found.']);
    }

    // Check if already in wishlist
    $wishlist = Wishlist::where('user_id', Auth::id())
        ->where('product_id', $product->id)
        ->first();

    if ($wishlist) {
        return response()->json([
            'status' => true,
            'message' => '($product->title) is already in your wishlist'
        ]);
    }

    // Add to wishlist
    Wishlist::create([
        'user_id' => Auth::id(),
        'product_id' => $product->id
    ]);

    return response()->json([
        'status' => true,
        'message' => '($product->title) added to your wishlist'
    ]);
}

    /**
     * Remove product from wishlist
     */
   public function removeProductFromWishList(Request $request)
    {
        try {
            $request->validate(['id' => 'required|integer']);

            if (!Auth::check()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'You must be logged in to remove items.'
                ], 401);
            }

            $wishlist = Wishlist::where('user_id', Auth::id())
                                ->where('id', $request->id) // note: using wishlist id (not product_id)
                                ->first();

            if (!$wishlist) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Product already removed or not found in wishlist.'
                ], 404);
            }

            $wishlist->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Product removed successfully.'
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            \Log::error('Wishlist remove error: '.$e->getMessage());
            return response()->json(['status' => false, 'message' => 'Server error while removing item.'], 500);
        }
    }

    /**
     * Static page by slug
     */
    public function page($slug)
    {
        $page = cache()->remember("page_{$slug}", 3600, function () use ($slug) {
            return Page::where('slug', $slug)->first();
        });

        if (!$page) {
            abort(404);
        }

        return view('front.page', compact('page'));
    }

    /**
     * Send contact email
     */
    public function sendContactEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:150',
            'email' => 'required|email',
            'subject' => 'required|string|min:10|max:255',
            'message' => 'required|string|min:5'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        $admin = User::find(1);

        if (!$admin || !$admin->email) {
            return response()->json([
                'status' => false,
                'message' => 'Admin email not found.'
            ]);
        }

        $mailData = [
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'mail_subject' => 'New Contact Email Received',
        ];

        try {
            Mail::to($admin->email)->send(new ContactEmail($mailData));

            return response()->json([
                'status' => true,
                'message' => 'Thanks for contacting us, we will get back to you soon.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Show product details page
     */
    public function show($slug)
    {
        $product = Product::with(['product_images', 'product_ratings'])
            ->where('slug', $slug)
            ->first();

        if (!$product) {
            return redirect()->route('front.shop')->with('error', 'Product not found');
        }

        $relatedProducts = collect();

        if (!empty($product->related_products)) {
            $relatedIds = explode(',', $product->related_products);
            $relatedProducts = Product::with('product_images')
                ->whereIn('id', $relatedIds)
                ->get();
        }

        return view('front.products.show', compact('product', 'relatedProducts'));
    }

public function viewCategory($slug)
{
    $category = Category::where('slug', $slug)->firstOrFail();
    $products = Product::where('category_id', $category->id)->get();

    return view('front.category_products', compact('category', 'products'));
}

public function submitProductRating(Request $request, $product_id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'required|string|max:1000',
    ]);

    ProductRating::create([
        'product_id' => $product_id,
        'username' => $request->name,
        'email' => $request->email,
        'rating' => $request->rating,
        'comment' => $request->comment,
    ]);

    return back()->with('success', 'Review submitted successfully!');
}

}
