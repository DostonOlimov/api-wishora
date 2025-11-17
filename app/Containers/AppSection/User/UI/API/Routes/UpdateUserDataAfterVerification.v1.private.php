<?php

/**
 * @apiGroup           User
 * @apiName            UpdateUserDataAfterVerification
 * @api                {patch} /v1/user/update-after-verification Update User Data After Verification
 * @apiDescription     Update user data (name, birth_date, gender) after email verification
 * @apiVersion         1.0.0
 * @apiPermission      Authenticated ['permissions' => '', 'roles' => '']
 *
 * @apiHeader          {String} accept=application/json
 * @apiHeader          {String} authorization=Bearer
 *
 * @apiBody           {String}  [name] User's name
 * @apiBody           {String}  [birth_date] User's birth date (YYYY-MM-DD)
 * @apiBody           {String}  [gender] User's gender (male, female, other)
 *
 * @apiSuccessExample  {json}  Success-Response:
 * HTTP/1.1 200 OK
 * {
 *   "data": {
 *     "id": "1",
 *     "name": "John Doe",
 *     "email": "john@example.com",
 *     "gender": "male",
 *     "birth": "1990-01-01",
 *     "email_verified_at": "2023-01-01T00:00:00.000000Z",
 *     "created_at": "2023-01-01T00:00:00.000000Z",
 *     "updated_at": "2023-01-01T00:00:00.000000Z"
 *   }
 * }
 */

use App\Containers\AppSection\User\UI\API\Controllers\UpdateUserDataAfterVerificationController;
use Illuminate\Support\Facades\Route;

Route::patch('user/update-after-verification', UpdateUserDataAfterVerificationController::class)
    ->middleware(['auth:api','verified']);
