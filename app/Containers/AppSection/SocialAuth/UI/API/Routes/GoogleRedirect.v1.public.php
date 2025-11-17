<?php

/**
 * @apiGroup           SocialAuth
 * @apiName            GoogleRedirect
 * @api                {get} /v1/auth/google/redirect Google Redirect
 * @apiDescription     Redirect user to Google for authentication
 * @apiVersion         1.0.0
 * @apiPermission      none
 *
 * @apiHeader          {String} accept=application/json
 *
 * @apiSuccessExample  {json}  Success-Response:
 * HTTP/1.1 302 Found
 * Location: https://accounts.google.com/o/oauth2/auth?client_id=...
 */

use App\Containers\AppSection\SocialAuth\UI\API\Controllers\GoogleRedirectController;
use Illuminate\Support\Facades\Route;

Route::get('auth/google/redirect', GoogleRedirectController::class);