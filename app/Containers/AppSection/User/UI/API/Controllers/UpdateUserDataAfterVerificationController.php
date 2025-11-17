<?php

namespace App\Containers\AppSection\User\UI\API\Controllers;

use App\Containers\AppSection\User\Actions\UpdateUserDataAfterVerificationAction;
use App\Containers\AppSection\User\UI\API\Requests\UpdateUserDataAfterVerificationRequest;
use App\Containers\AppSection\User\UI\API\Transformers\UserTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class UpdateUserDataAfterVerificationController extends ApiController
{
    public function __invoke(UpdateUserDataAfterVerificationRequest $request, UpdateUserDataAfterVerificationAction $action): JsonResponse
    {
        $user = $action->run($request->user(), $request->validated());

        return $this->success($user,UserTransformer::class)->respond();
    }
}