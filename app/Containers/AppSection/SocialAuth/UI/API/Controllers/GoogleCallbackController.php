<?php

namespace App\Containers\AppSection\SocialAuth\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\SocialAuth\Actions\GoogleLoginAction;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

final class GoogleCallbackController extends ApiController
{
    public function __invoke(Request $request, GoogleLoginAction $action)
    {
        try {
            // Get the user from Google OAuth
            $googleUser = Socialite::driver('google')->stateless()->user();
            
            // Use the existing GoogleLoginAction to process the user
            $token = $action->run($googleUser);

            $frontendRedirect = config('app.frontend_url', 'http://localhost:3000') . '/auth/callback?token=' . $token;
            
             return redirect($frontendRedirect);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Authentication failed: ' . $e->getMessage()], 401);
        }
    }
}