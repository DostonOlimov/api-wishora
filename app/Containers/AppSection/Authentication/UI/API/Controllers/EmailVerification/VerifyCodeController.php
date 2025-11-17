<?php

namespace App\Containers\AppSection\Authentication\UI\API\Controllers\EmailVerification;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Authentication\Actions\EmailVerification\CreateTokenForVerifiedUserAction;
use App\Containers\AppSection\Authentication\Actions\EmailVerification\VerifyCodeAction;
use App\Containers\AppSection\Authentication\UI\API\Requests\EmailVerification\VerifyCodeRequest;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class VerifyCodeController extends ApiController
{
    public function __invoke(
        VerifyCodeRequest $request, 
        VerifyCodeAction $action, 
        CreateTokenForVerifiedUserAction $createTokenAction
    ): JsonResponse {
        $user = $action->run($request->email, $request->code);
        
        // Generate token for the verified user
        $token = $createTokenAction->run($user);

        return Response::json($token);
    }
}