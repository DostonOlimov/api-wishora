<?php

/**
 * @apiGroup           User
 *
 * @apiName            CheckEmailRegistered
 *
 * @api                {get} /v1/users/check-email Check if Email is Registered
 *
 * @apiDescription     Check if an email address is already registered in the system
 *
 * @apiVersion         1.0.0
 *
 * @apiPermission      none
 *
 * @apiHeader          {String} accept=application/json
 *
 * @apiQuery           {String} email The email address to check
 *
 * @apiSuccessExample  {json}       Success-Response:
 * HTTP/1.1 200 OK
 * {
 *   "data": {
 *     "is_registered": true
 *   }
 * }
 */

use App\Containers\AppSection\User\UI\API\Controllers\CheckEmailRegisteredController;
use Illuminate\Support\Facades\Route;

Route::get('users/check-email', CheckEmailRegisteredController::class);