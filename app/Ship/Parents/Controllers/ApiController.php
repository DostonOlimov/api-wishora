<?php

namespace App\Ship\Parents\Controllers;

use Apiato\Core\Controllers\ApiController as AbstractApiController;
use Flugg\Responder\Http\MakesResponses;

abstract class ApiController extends AbstractApiController
{
    use MakesResponses;
}
