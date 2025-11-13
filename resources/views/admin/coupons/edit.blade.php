public function update(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'code' => 'required|unique:discount_codes,code,'.$id,
        'name' => 'required',
        'discount_amount' => 'required|numeric',
        'type' => 'required|in:percent,fixed',
        'status' => 'required|boolean',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors(),
        ]);
    }

    $coupon = DiscountCode::findOrFail($id);
    $coupon->fill($request->all());
    $coupon->save();

    return response()->json([
        'status' => true,
        'message' => 'Coupon updated successfully!',
    ]);
}
