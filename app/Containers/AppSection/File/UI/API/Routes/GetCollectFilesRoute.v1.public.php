<?php

/**
 * @apiGroup           File
 * @apiName            
 *
 * @api                {GET} /v1/get-collection-files 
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

use App\Containers\AppSection\File\UI\API\Controllers\GetCollectFilesController;
use Illuminate\Support\Facades\Route;

Route::get('get-collection-files', GetCollectFilesController::class)
    ->withoutMiddleware('api');

