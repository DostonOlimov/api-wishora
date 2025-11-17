<?php

namespace App\Containers\AppSection\Authentication\Providers;

use App\Ship\Parents\Providers\ServiceProvider as ParentServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;


final class RouteServiceProvider extends ParentServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        RateLimiter::for('send-email-code', function (Request $request) {
        // Use the email if provided, otherwise fallback to IP
        $email = (string) $request->input('email');
        $key = $email ? sha1($email) : $request->ip();

        // Allow up to 6 attempts per minute per email/IP
        return [
            Limit::perMinute(6)->by($key)->response(function () {
                return response()->json([
                    'message' => 'Too many attempts. Please try again after 1 minute.',
                ], 429);
            }),
        ];
    });
    }
}
