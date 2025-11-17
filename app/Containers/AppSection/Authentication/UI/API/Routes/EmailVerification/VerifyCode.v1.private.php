<?php

/**
 * @apiGroup           Authentication
 *
 * @apiName            VerifyEmail
 *
 * @api                {post} /v1/email/verify-code Verify Email
 *
 * @apiDescription     Verify user email by passing the user email and verification code. Returns access token upon successful verification.
 *
 * @apiVersion         1.0.0
 *
 * @apiPermission      none
 *
 * @apiHeader          {String} accept=application/json
 *
 * @apiParam           {String} email The user email
 * @apiParam           {String} code The 6-digit verification code
 *
 * @apiSuccessExample  {json} Success-Response:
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
use App\Containers\AppSection\Authentication\UI\API\Controllers\EmailVerification\VerifyCodeController;
use Illuminate\Support\Facades\Route;

Route::post('email/verify-code', VerifyCodeController::class)
    ->name('verification.verify');