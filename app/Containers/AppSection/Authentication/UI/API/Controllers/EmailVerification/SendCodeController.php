<?php

namespace App\Containers\AppSection\Authentication\UI\API\Controllers\EmailVerification;

use App\Containers\AppSection\Authentication\Actions\EmailVerification\SendCodeAction;
use App\Containers\AppSection\Authentication\UI\API\Requests\EmailVerification\SendCodeRequest;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class SendCodeController extends ApiController
{
    public function __invoke(SendCodeRequest $request, SendCodeAction $action): JsonResponse
    {
        $action->run($request->email);

        return  $this->success()->respond();
    }
}
