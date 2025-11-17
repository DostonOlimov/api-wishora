<?php

namespace App\Containers\AppSection\Authentication\Providers;

use App\Ship\Parents\Providers\ServiceProvider as ParentServiceProvider;

final class EmailVerificationServiceProvider extends ParentServiceProvider
{
    public function boot(): void
    {
        // VerifyEmail::createUrlUsing(new GenerateUrlAction());
    }
}
