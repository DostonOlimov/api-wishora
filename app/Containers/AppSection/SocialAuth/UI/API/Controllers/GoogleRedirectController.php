<?php

namespace App\Containers\AppSection\SocialAuth\UI\API\Controllers;

use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

final class GoogleRedirectController extends ApiController
{
    public function __invoke(Request $request)
    {
         $state = $request->query('state') ?? '/';
        // store state in session if you use server-side state. For stateless APIs, include it in the redirect URL.

        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirectUrl(config('services.google.redirect'))
            ->with(['state' => $state])
            ->redirect();
    }
}