<?php

/**
 * @apiGroup           SocialAuth
 * @apiName            GoogleCallback
 * @api                {get} /v1/auth/google/callback Google Callback
 * @apiDescription     Handle Google OAuth callback and return authentication token
 * @apiVersion         1.0.0
 * @apiPermission      none
 *
 * @apiHeader          {String} accept=application/json
 *
 * @apiQuery           {String} code Google OAuth authorization code
 * @apiQuery           {String} state OAuth state parameter
 *
 * @apiSuccessExample  {json}  Success-Response:
 * HTTP/1.1 200 OK
 * {
 *   "data": {
 *     "token_type": "Bearer",
 *     "expires_in": 315360000,
 *     "access_token": "eyJ0eXAiOiJKV1QiLCJhbG...",
 *     "refresh_token": "ZFDPA1S7H8Wydjkjl+xt+hPGWTagX..."
 *   }
 * }
 */

use App\Containers\AppSection\SocialAuth\UI\API\Controllers\GoogleCallbackController;
use Illuminate\Support\Facades\Route;

Route::get('auth/google/callback', GoogleCallbackController::class);