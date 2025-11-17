<?php

/**
 * @apiGroup           Authentication
 *
 * @apiName            LoginUser
 *
 * @api                {post} /v1/login Login User
 *
 * @apiDescription     Login a user using their email and password to get access token
 *
 * @apiVersion         1.0.0
 *
 * @apiPermission      none
 *
 * @apiHeader          {String} accept=application/json
 *
 * @apiBody            {String} email
 * @apiBody            {String} password
 *
 * @apiSuccessExample  {json}       Success-Response:
 * HTTP/1.1 200 OK
 * {
 * "data": {
 * "token_type": "Bearer",
 * "expires_in": 315360000,
 * "access_token": "eyJ0eXAiOiJKV1QiLCJhbG...",
 * "refresh_token": "ZFDPA1S7H8Wydjkjl+xt+hPGWTagX..."
 * }
 * }
 */

use App\Containers\AppSection\Authentication\UI\API\Controllers\WebClient\IssueTokenController;
use Illuminate\Support\Facades\Route;

Route::post('/login', IssueTokenController::class);