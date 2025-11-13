<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::latest();

        if (!empty($request->get('keyword'))) {
            $keyword = $request->get('keyword');
            $users = $users->where('name', 'like', "%$keyword%")
                           ->orWhere('email', 'like', "%$keyword%");
        }

        $users = $users->paginate(10);

        return view('admin.users.list', [
            'users' => $users
        ]);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required',
            'password' => 'required|min:5',
            'email'    => 'required|email|unique:users',
            'phone'    => 'required',
        ]);

        if ($validator->passes()) {
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->status = $request->status ?? 0;
            $user->password = Hash::make($request->password);
            $user->save();

            $message = 'User added successfully';
            session()->flash('success', $message);

            return response()->json([
                'status'  => true,
                'message' => $message
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    public function edit($id)
    {
        $user = User::find($id);

        if ($user == null) {
            $message = 'User not found.';
            session()->flash('error', $message);
            return redirect()->route('users.index');
        }

        return view('admin.users.edit', [
            'user' => $user
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if ($user == null) {
            $message = 'User not found.';
            session()->flash('error', $message);

            return response()->json([
                'status'  => false,
                'message' => $message
            ]);
        }

        $validator = Validator::make($request->all(), [
            'name'     => 'required',
            'password' => 'nullable|min:5',
            'email'    => 'required|email|unique:users,email,' . $id,
            'phone'    => 'required',
        ]);

        if ($validator->passes()) {
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->status = $request->status ?? $user->status;

            if (!empty($request->password)) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            $message = 'User updated successfully';
            session()->flash('success', $message);

            return response()->json([
                'status'  => true,
                'message' => $message
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    public function destroy($id)
    {
        $user = User::find($id);

        if ($user == null) {
            $message = 'User not found.';
            session()->flash('error', $message);

            return response()->json([
                'status'  => false,
                'message' => $message
            ]);
        }

        $user->delete();

        $message = 'User deleted successfully.';
        session()->flash('success', $message);

        return response()->json([
            'status'  => true,
            'message' => $message
        ]);
    }
}
