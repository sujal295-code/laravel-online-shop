<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DiscountCoupon;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class DiscountCodeController extends Controller
{
 
    public function index(Request $request)
    {
        $discountCoupons = DiscountCoupon::query();

        if (!empty($request->get('keyword'))) {
            $keyword = $request->get('keyword');
            $discountCoupons->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('code', 'like', "%{$keyword}%");
            });
        }

        $discountCoupons = $discountCoupons->latest()->paginate(10);

        return view('admin.coupons.list', compact('discountCoupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|unique:discount_coupons,code',
            'type' => 'required|in:percent,fixed',
            'discount_amount' => 'required|numeric',
            'status' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }

        if (!empty($request->starts_at)) {
            $now = Carbon::now();
            $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->starts_at);

            if ($startAt->lte($now)) {
                return response()->json([
                    'status' => false,
                    'errors' => ['starts_at' => 'Start date cannot be earlier than current date/time.'],
                ]);
            }
        }

        if (!empty($request->starts_at) && !empty($request->expires_at)) {
            $expiresAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->expires_at);
            $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->starts_at);

            if (!$expiresAt->gt($startAt)) {
                return response()->json([
                    'status' => false,
                    'errors' => ['expires_at' => 'Expiry date must be later than start date.'],
                ]);
            }
        }

        $discountCode = new DiscountCoupon();
        $discountCode->code = $request->code;
        $discountCode->name = $request->name;
        $discountCode->description = $request->description;
        $discountCode->max_user = $request->max_user;
        $discountCode->max_user_user = $request->max_user_user;
        $discountCode->type = $request->type;
        $discountCode->discount_amount = $request->discount_amount;
        $discountCode->min_amount = $request->min_amount;
        $discountCode->status = $request->status;
        $discountCode->starts_at = $request->starts_at;
        $discountCode->expires_at = $request->expires_at;
        $discountCode->save();

        $message = 'Discount Coupon added successfully.';
        session()->flash('success', $message);

        return response()->json([
            'status' => true,
            'message' => $message,
        ]);
    }

    public function edit($id)
    {
        $coupon = DiscountCoupon::find($id);

        if (!$coupon) {
            session()->flash('error', 'Record not found');
            return redirect()->route('coupons.index');
        }

        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, $id)
    {
        $discountCode = DiscountCoupon::find($id);

        if (!$discountCode) {
            return response()->json([
                'status' => false,
                'errors' => ['general' => 'Record not found.'],
            ]);
        }

        $validator = Validator::make($request->all(), [
            'code' => 'required|unique:discount_coupons,code,' . $id,
            'type' => 'required|in:percent,fixed',
            'discount_amount' => 'required|numeric',
            'status' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }

        if (!empty($request->starts_at) && !empty($request->expires_at)) {
            try {
                $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->starts_at);
                $expiresAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->expires_at);

                if (!$expiresAt->gt($startAt)) {
                    return response()->json([
                        'status' => false,
                        'errors' => ['expires_at' => 'Expiry date must be later than start date.'],
                    ]);
                }
            } catch (\Exception $e) {
                return response()->json([
                    'status' => false,
                    'errors' => ['dates' => 'Invalid date format. Use Y-m-d H:i:s'],
                ]);
            }
        }

        $discountCode->fill([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'max_user' => $request->max_user,
            'max_user_user' => $request->max_user_user,
            'type' => $request->type,
            'discount_amount' => $request->discount_amount,
            'min_amount' => $request->min_amount,
            'status' => $request->status,
            'starts_at' => $request->starts_at,
            'expires_at' => $request->expires_at,
        ]);

        $discountCode->save();

        $message = 'Discount Coupon updated successfully.';
        session()->flash('success', $message);

        return response()->json([
            'status' => true,
            'message' => $message,
        ]);
    }

    public function destroy($id)
    {
        $discountCode = DiscountCoupon::find($id);

        if (!$discountCode) {
            return response()->json([
                'status' => false,
                'message' => 'Record not found',
            ]);
        }

        $discountCode->delete();

        session()->flash('success', 'Discount Coupon deleted successfully.');
        return response()->json([
            'status' => true,
            'message' => 'Discount Coupon deleted successfully.',
        ]);
    }
}
