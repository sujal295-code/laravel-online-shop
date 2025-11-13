<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OrderItem;
use App\Models\Country;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Mail\ResetPasswordEmail;

class AuthController extends Controller
{
    public function login()
    {
        return view('front.account.login');
    }

    public function register()
    {
        return view('front.account.register');
    }

    public function processRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|min:3',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:5|confirmed',
        ]);

        if ($validator->passes()) {
            $user = new User();
            $user->name     = $request->name;
            $user->email    = $request->email;
            $user->phone    = $request->phone;
            $user->password = Hash::make($request->password);
            $user->save();

            
            session()->flash('success', 'You have been registered successfully.');

             try {
            Mail::to($user->email)->queue(new \App\Mail\WelcomeEmail($user));
        } catch (\Exception $e) {
            \Log::error('Failed to send welcome email: ' . $e->getMessage());
        }

            return response()->json(['status' => true]);
        }

        return response()->json(['status' => false, 'errors' => $validator->errors()]);
    }

    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->route('account.login')
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('account.profile'))
                ->with('success', 'You are logged in successfully!');
        }

        return redirect()->route('account.login')
            ->withInput($request->only('email'))
            ->with('error', 'Either email or password is incorrect.');
    }

    public function profile()
    {
        $user = Auth::user();
        $countries = Country::orderBy('name', 'ASC')->get();
        $address = CustomerAddress::where('user_id', $user->id)->first();

        return view('front.account.profile', compact('user', 'countries', 'address'));
    }

    public function updateProfile(Request $request)
    {
        $userId = Auth::id();

        $validator = Validator::make($request->all(), [
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $userId,
            'phone' => 'required',
        ]);

        if ($validator->passes()) {
            $user = User::findOrFail($userId);
            $user->update($request->only('name', 'email', 'phone'));

            session()->flash('success', 'Profile updated successfully.');

            return response()->json(['status' => true, 'message' => 'Profile updated successfully']);
        }

        return response()->json(['status' => false, 'errors' => $validator->errors()]);
    }

   public function updateAddress(Request $request)
{
    $userId = Auth::id();

    $validator = Validator::make($request->all(), [
        'first_name' => 'required|min:3',
        'last_name'  => 'required',
        'email'      => 'required|email',
        'country_id' => 'required',
        'address'    => 'required|min:10',
        'city'       => 'required',
        'state'      => 'required',
        'zip'        => 'required',
        'mobile'     => 'required',
    ]);

    if ($validator->passes()) {
        CustomerAddress::updateOrCreate(
            ['user_id' => $userId],
            $request->only('first_name', 'last_name', 'email', 'mobile', 'country_id', 'address', 'apartment', 'city', 'state', 'zip')
        );

        return response()->json([
            'status' => true,
            'message' => 'Address updated successfully!'
        ]);
    }

    return response()->json([
        'status' => false,
        'errors' => $validator->errors()
    ]);
}


    public function logout()
    {
        Auth::logout();

        return redirect()->route('account.login')
            ->with('success', 'You successfully logged out!');
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();

        return view('front.account.order', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Order::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
        $orderItems = OrderItem::where('order_id', $id)->get();

        return view('front.account.order-detail', [
            'order'           => $order,
            'orderItems'      => $orderItems,
            'orderItemsCount' => $orderItems->count(),
        ]);
    }

   public function wishlist()
{
    $wishlists = Wishlist::where('user_id', Auth::id())
                    ->with(['product', 'product.product_images'])
                    ->get();

    return view('front.account.wishlist', compact('wishlists'));
}


    public function removeProductFromWishList(Request $request)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())->where('product_id', $request->id)->first();

        if (!$wishlist) {
            session()->flash('error', 'Product already removed');
        } else {
            $wishlist->delete();
            session()->flash('success', 'Product removed successfully');
        }

        return response()->json(['status' => true]);
    }

    public function showChangePasswordForm()
    {
        return view('front.account.change-password');
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password'     => 'required',
            'new_password'     => 'required|min:5',
            'confirm_password' => 'required|same:new_password',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()]);
        }

        $user = Auth::user();

        if (!Hash::check($request->old_password, $user->password)) {
            session()->flash('error', 'Your old password is incorrect.');
            return response()->json(['status' => false]);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        session()->flash('success', 'You have successfully changed your password.');
        return response()->json(['status' => true]);
    }

    public function forgotPassword()
    {
        return view('front.account.forgot-password');
    }

    public function processForgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), ['email' => 'required|email|exists:users,email']);

        if ($validator->fails()) {
            return redirect()->route('front.forgotPassword')->withInput()->withErrors($validator);
        }

        $token = Str::random(60);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        DB::table('password_reset_tokens')->insert([
            'email'      => $request->email,
            'token'      => $token,
            'created_at' => now(),
        ]);

        $user = User::where('email', $request->email)->first();

        $fromData = [
            'token'       => $token,
            'user'        => $user, 
            'mailSubject' => ' you have requested to reset your password'    
         ];

        Mail::to($request->email)->send(new ResetPasswordEmail($fromData));

        return redirect()->route('front.forgotPassword')->with('success', 'Please check your inbox to reset your password.');
    }

    public function resetPassword($token)
    {
        $tokenExist = DB::table('password_reset_tokens')->where('token', $token)->first();

        if (!$tokenExist) {
            return redirect()->route('front.forgotPassword')->with('error', 'Invalid request');
        }

        return view('front.account.reset-password', ['token' => $token]);
    }

    public function processResetPassword(Request $request)
    {
        $token = $request->token;

        $tokenObj = DB::table('password_reset_tokens')->where('token', $token)->first();

        if (!$tokenObj) {
            return redirect()->route('front.forgotPassword')->with('error', 'Invalid request');
        }

        $validator = Validator::make($request->all(), [
            'new_password'     => 'required|min:5',
            'confirm_password' => 'required|same:new_password',
        ]);

        if ($validator->fails()) {
            return redirect()->route('front.resetPassword', $token)->withErrors($validator);
        }

        $user = User::where('email', $tokenObj->email)->firstOrFail();

        $user->update(['password' => Hash::make($request->new_password)]);

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        return redirect()->route('account.login')->with('success', 'You have successfully updated your password.');
    }
}
