<?php

/**
 * @apiGroup           File
 * @apiName
 *
 * @api                {DELETE} /v1/files/:code
 * @apiDescription     Endpoint description here...
 *
 * @apiVersion         1.0.0
 * @apiPermission      Authenticated ['permissions' => '', 'roles' => '']
 *
 * @apiHeader          {String} accept=application/json
 * @apiHeader          {String} authorization=Bearer
 *
 * @apiParam           {String} parameters here...
 *
 * @apiSuccessExample  {json} Success-Response:
 * HTTP/1.1 200 OK
 * {
 *     // Insert the response of the request here...
 * }
 */

use App\Containers\AppSection\File\UI\API\Controllers\Controller;
use App\Containers\AppSection\File\UI\API\Controllers\DeleteFileController;
use Illuminate\Support\Facades\Route;

Route::delete('files/{code}', DeleteFileController::class)
    ->middleware(['auth:api']);

