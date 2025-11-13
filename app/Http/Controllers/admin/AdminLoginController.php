<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminLoginController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function index()
    {
        return view('admin.login');
    }

    /**
     * Handle admin authentication request.
     */
    public function authenticate(Request $request)
    {
        // Validate form input
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->passes()){

       
        if (Auth::guard('admin')->attempt([
             'email' => $request->email,
             'password' =>   $request->password ], $request->get('remember'))) {

            $admin = Auth::guard('admin')->user();

            // Check if the logged in user has role = 2 (authorized admin)
          if ($admin->role == 2) {
             return redirect()->route('admin.dashboard');
         } else {
             Auth::guard('admin')->logout();
             return redirect()->route('admin.login')
                 ->with('error', 'You are not authorized to access the admin panel.');
         }

           
    

        } else {
            return redirect()->route('admin.login')
                ->with('error', 'Either Email or Password is incorrect.');
        }
    } else {
         
            return redirect()->route('admin.login')
                ->withErrors($validator)
                ->withInput($request->only('email'));   
       }
   }
}