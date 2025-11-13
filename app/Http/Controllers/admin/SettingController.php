<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class SettingController extends Controller
{
    public function showChangePasswordForm() {
        return view('admin.change-password');
    }

    public function processChangePassword(Request $request)
{
    $validator = Validator::make($request->all(), [
        'old_password' => 'required',
        'new_password' => 'required|min:5',
        'confirm_password' => 'required|same:new_password',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors(),
        ]);
    }

    
    $id = Auth::user()->id; 
    $user = User::where('id', $id)->first();

    if (!Hash::check($request->old_password, $user->password)) {
        session()->flash('error', 'Your old password is incorrect, please try again.');
        return response()->json([
            'status' => false,
            'errors' => ['old_password' => 'Old password is incorrect.'],
        ]);
    }

    // Update password
    User::where('id', $id)->update([
        'password' => Hash::make($request->new_password),
    ]);

    session()->flash('success', 'You have successfully changed your password.');

    return response()->json([
        'status' => true,
        'message' => 'Password changed successfully!',
    ]);
}
}
