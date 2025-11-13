<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\CustomerAddress;
use App\Models\DiscountCoupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingCharge;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
  
    public function addToCart(Request $request)
{
    try {
        // Validate input
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty'        => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        // Check stock if tracked
        if($product->track_qty === 'Yes' && $request->qty > $product->qty){
            return response()->json([
                'status' => false,
                'message' => 'Requested quantity exceeds available stock.'
            ]);
        }

        // Add to cart
        Cart::add([
            'id'      => $product->id,
            'name'    => $product->title,
            'qty'     => $request->qty,
            'price'   => $product->price,
            'weight'  => 0,
            'options' => [
                'image' => $product->product_images->first()?->image ?? null
            ]
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Product added to cart successfully',
            'cartCount' => Cart::count()
        ]);

    } catch (\Exception $e) {
        // Return detailed error for debugging
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong! Please try again.',
            'error' => $e->getMessage()
        ]);
    }
}
    /**
     * ✅ Show Cart Page
     */
    public function cart()
    {
        $data['cartContent'] = Cart::content();
        return view('front.cart', $data);
    }

    /**
     * ✅ Update Cart Quantity
     */
    public function updateCart(Request $request)
    {
        $rowId = $request->rowId;
        $qty = $request->qty;
        $item = Cart::get($rowId);

        if (!$item) {
            return response()->json(['status' => false, 'message' => 'Item not found.']);
        }

        $product = Product::find($item->id);
        if ($product->track_qty == 'Yes' && $qty > $product->qty) {
            return response()->json([
                'status' => false,
                'message' => 'Only ' . $product->qty . ' quantity available.'
            ]);
        }

        Cart::update($rowId, $qty);

        return response()->json([
            'status' => true,
            'message' => 'Cart updated successfully.'
        ]);
    }

    /**
     * ✅ Delete Cart Item
     */
    public function deleteItem(Request $request)
    {
        $rowId = $request->rowId;
        $item = Cart::get($rowId);

        if (!$item) {
            return response()->json(['status' => false, 'message' => 'Item not found in cart.']);
        }

        Cart::remove($rowId);

        return response()->json([
            'status' => true,
            'message' => 'Item removed successfully.'
        ]);
    }

    /**
     * ✅ Checkout Page
     */
    public function checkout()
    {
        if (Cart::count() == 0) {
            return redirect()->route('front.cart');
        }

        if (!Auth::check()) {
            session(['url.intended' => url()->current()]);
            return redirect()->route('account.login');
        }

        $customerAddress = CustomerAddress::where('user_id', Auth::id())->first();
        session()->forget('url.intended');

        $countries = Country::orderBy('name', 'asc')->get();
        $subTotal = Cart::subtotal(2, '.', '');
        $discount = 0;

        if (session()->has('code')) {
            $code = session()->get('code');
            $discount = $code->type == 'percent'
                ? ($code->discount_amount / 100) * $subTotal
                : $code->discount_amount;
        }

        $totalShippingCharge = 0;
        if ($customerAddress && $customerAddress->country_id) {
            $shippingInfo = ShippingCharge::where('country_id', $customerAddress->country_id)->first();
            if ($shippingInfo) {
                $totalQty = Cart::content()->sum('qty');
                $totalShippingCharge = $totalQty * $shippingInfo->amount;
            }
        }

        $grandTotal = ($subTotal - $discount) + $totalShippingCharge;

        return view('front.checkout', compact(
            'countries',
            'customerAddress',
            'totalShippingCharge',
            'discount',
            'grandTotal'
        ));
    }

    /**
     * ✅ Process Checkout (COD)
     */
   public function processCheckout(Request $request)
{
    // 1. Validate request
    $validator = Validator::make($request->all(), [
        'first_name' => 'required|min:3',
        'last_name'  => 'required',
        'email'      => 'required|email',
        'country'    => 'required',
        'address'    => 'required|min:10',
        'city'       => 'required',
        'state'      => 'required',
        'zip'        => 'required',
        'mobile'     => 'required',
        'payment_method' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status'  => false,
            'message' => 'Please fix the errors',
            'errors'  => $validator->errors(),
        ]);
    }

    // 2. Get authenticated user
    $user = Auth::user();

    // 3. Ensure cart is not empty
    if (Cart::count() == 0) {
        return response()->json([
            'status' => false,
            'message' => 'Your cart is empty.'
        ]);
    }

    // 4. Update or create shipping address
    CustomerAddress::updateOrCreate(
        ['user_id' => $user->id],
        [
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'mobile'     => $request->mobile,
            'country_id' => $request->country,
            'address'    => $request->address,
            'apartment'  => $request->apartment,
            'city'       => $request->city,
            'state'      => $request->state,
            'zip'        => $request->zip,
        ]
    );

    // 5. Payment method check
    if (!in_array($request->payment_method, ['cod', 'stripe'])) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid payment method.'
        ]);
    }

    // 6. Calculate totals
    $subTotal = (float) str_replace(',', '', Cart::subtotal(2, '.', '')); // Remove commas
    $discount = 0;
    $shipping = 0;
    $promoCode = '';
    $discountCodeId = null;

    if (session()->has('code')) {
        $code = session()->get('code');
        $discount = $code->type == 'percent'
            ? ($code->discount_amount / 100) * $subTotal
            : $code->discount_amount;
        $discountCodeId = $code->id;
        $promoCode = $code->code;
    }

    $shippingInfo = ShippingCharge::where('country_id', $request->country)->first();
    $totalQty = Cart::content()->sum('qty');
    $shipping = $shippingInfo ? $totalQty * $shippingInfo->amount : 0;
    $grandTotal = max(0, ($subTotal - $discount) + $shipping);

    // 7. Create order
    $order = Order::create([
        'subtotal' => $subTotal,
        'shipping' => $shipping,
        'grand_total' => $grandTotal,
        'discount' => $discount,
        'coupon_code_id' => $discountCodeId,
        'coupon_code' => $promoCode,
        'payment_status' => 'not paid',
        'status' => 'pending',
        'user_id' => $user->id,
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'email' => $request->email,
        'mobile' => $request->mobile,
        'address' => $request->address,
        'apartment' => $request->apartment,
        'state' => $request->state,
        'city' => $request->city,
        'zip' => $request->zip,
        'notes' => $request->order_notes,
        'country_id' => $request->country,
    ]);

    // 8. Create order items & reduce product stock
    foreach (Cart::content() as $item) {
        OrderItem::create([
            'product_id' => $item->id,
            'order_id'   => $order->id,
            'name'       => $item->name,
            'qty'        => $item->qty,
            'price'      => $item->price,
            'total'      => $item->price * $item->qty,
        ]);

        $product = Product::find($item->id);
        if ($product && $product->track_qty == 'Yes') {
            $product->qty = max(0, $product->qty - $item->qty);
            $product->save();
        }
    }

    // 9. Clear cart and discount session
    Cart::destroy();
    session()->forget('code');
    session()->flash('success', 'Your order has been placed successfully.');

    // 10. Return response
    return response()->json([
        'status' => true,
        'message' => 'Order placed successfully.',
        'orderId' => $order->id,
    ]);
}


    /**
     * ✅ Thank You Page
     */
    public function thankyou($id)
    {
        return view('front.thanks', ['id' => $id]);
    }
}
