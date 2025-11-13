<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Models\User;


class MailController extends Controller
{
    //
public function welcomeEmail()
    {
        $user = User::where('email', 'rajputsujal275@gmail.com')->first();

        if (!$user) {
            dd('User not found');
        }

        Mail::to('onlineshop@.com')->send(new WelcomeEmail);

        return 'welcome register';
    }
}
