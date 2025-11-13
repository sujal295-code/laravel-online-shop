<?php

use App\Models\OrderEmail;
use App\Models\Category;
use App\Models\Order;
use App\Models\Page;
use App\Models\Country;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Mail;

if (!function_exists('getCategories')) {
    function getCategories()
    {
        // Home page ke liye sirf active aur showHome == Yes categories
        return Category::with('sub_category')
            ->where('status', 1)
            ->where('showHome', 'Yes')
            ->orderBy('id', 'DESC')
            ->get();
    }
}

if (!function_exists('getProductImage')) {
    function getProductImage($productId)
    {
        return ProductImage::where('product_id', $productId)->first();
    }
}

if (!function_exists('orderEmail')) {
    function orderEmail($orderId, $userType = 'customer')
    {
        $order = Order::where('id', $orderId)->with('items')->first();

        if (!$order) {
            return false; // safety check
        }

        if ($userType === 'customer') {
            $subject = 'Thanks for your order';
            $email = $order->email;
        } else {
            $subject = 'You have received a new order';
            $email = env('ADMIN_EMAIL'); // fixed typo (evn → env)
        }

        $mailData = [
            'subject' => $subject,
            'order' => $order,
            'userType' => $userType
        ];

        Mail::to($email)->send(new OrderEmail($mailData));

        return true;
    }
}

if (!function_exists('getCountryInfo')) {
    function getCountryInfo($id)
    {
        return Country::find($id);
    }
}

if (!function_exists('staticPages')) {
    function staticPages()
    {
        return Page::orderBy('name', 'ASC')->get();
    }
}
