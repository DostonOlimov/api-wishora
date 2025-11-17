<?php

namespace App\Containers\AppSection\Authentication\Listeners;

use App\Containers\AppSection\Authentication\Events\MyRegisteredEvent;
use App\Containers\AppSection\Authentication\Notifications\SendCodeVerified;
use App\Ship\Parents\Listeners\Listener as ParentListener;
use Illuminate\Contracts\Queue\ShouldQueue;

final class SendVerifyCodeNotification extends ParentListener implements ShouldQueue
{
    public function __construct()
    {
    }

    public function __invoke(MyRegisteredEvent $event): void
    {
         $user = $event->user;

        // Only send if email is not already verified
        if ($user->hasVerifiedEmail()) {
            return;
        }

        // Generate and send verification code
        $code = $user->generateVerificationCode();
        $user->notify(new SendCodeVerified($code));
    }
}
