<?php

namespace App\Containers\AppSection\User\UI\API\Controllers;

use App\Containers\AppSection\User\Actions\CheckEmailRegisteredAction;
use App\Containers\AppSection\User\UI\API\Requests\CheckEmailRegisteredRequest;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

class CheckEmailRegisteredController extends ApiController
{
    public function __invoke(CheckEmailRegisteredRequest $request, CheckEmailRegisteredAction $action): JsonResponse
    {
        $isRegistered = $action->run($request->query('email'));

        return $this->success(['is_registered' => $isRegistered])->respond();
    }
}