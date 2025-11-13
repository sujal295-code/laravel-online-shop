<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserSignupEmail;
use App\Mail\EcommerceNotification;

class SendSignupEmail implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
 public function handle(Registered $event): void
{
    $user = $event->user;

    // Queue welcome email
    Mail::to($user->email)->queue(new UserSignupEmail($user));

    // Queue detailed notification
    Mail::to($user->email)->queue(new EcommerceNotification(
        'Welcome to Our Store!',
        'Account Created Successfully',
        "Hi {$user->name},\n\nYour account has been created successfully. You can now log in and start shopping!",
        $user
    ));
}

}
