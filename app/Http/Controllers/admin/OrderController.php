<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display all orders
     */
    public function index(Request $request)
    {
        $orders = Order::latest('orders.created_at')
            ->select('orders.*', 'users.name', 'users.email')
            ->leftJoin('users', 'users.id', '=', 'orders.user_id');

        if ($request->get('keyword') != "") {
            $keyword = $request->keyword;
            $orders = $orders->where(function ($query) use ($keyword) {
                $query->where('users.name', 'like', "%{$keyword}%")
                      ->orWhere('users.email', 'like', "%{$keyword}%")
                      ->orWhere('orders.id', 'like', "%{$keyword}%");
            });
        }

        $orders = $orders->paginate(10);

        return view('admin.orders.list', [
            'orders' => $orders
        ]);
    }

    /**
     * Show order detail
     */
    public function detail($orderId)
    {
        $order = Order::select('orders.*', 'countries.name as countryName')
            ->leftJoin('countries', 'countries.id', '=', 'orders.country_id')
            ->where('orders.id', $orderId)
            ->first();

        $orderItems = OrderItem::where('order_id', $orderId)->get();

        return view('admin.orders.detail', [
            'order' => $order,
            'orderItems' => $orderItems
        ]);
    }

    /**
     * Change order status via AJAX
     */
    public function changeOrderStatus(Request $request, $orderId)
    {
        $request->validate([
            'status' => 'required|string',
            'shipped_date' => 'nullable|date',
        ]);

        $order = Order::findOrFail($orderId);
        $order->status = $request->status;
        $order->shipped_date = $request->shipped_date;

        // Auto-fill shipped_date if status is shipped
        if ($request->status === 'shipped' && empty($request->shipped_date)) {
            $order->shipped_date = now();
        }

        $order->save();

        $message = 'Order status updated successfully.';

        session()->flash('success', $message);

        return response()->json([
            'status' => true,
            'message' => $message
        ]);
    }

    /**
     * Send order invoice email
     */
    public function sendInvoiceEmail(Request $request, $orderId)
    {
        orderEmail($orderId, $request->userType);

        $message = 'Order email sent successfully.';

        session()->flash('success', $message);

        return response()->json([
            'status' => true,
            'message' => $message
        ]);
    }
}
