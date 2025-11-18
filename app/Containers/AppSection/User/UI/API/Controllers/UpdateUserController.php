<?php

namespace App\Containers\AppSection\User\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\User\Actions\UpdateUserProfileAction;
use App\Containers\AppSection\User\UI\API\Requests\UpdateUserRequest;
use App\Containers\AppSection\User\UI\API\Transformers\UserTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class UpdateUserController extends ApiController
{
    public function __construct(
        private readonly UpdateUserProfileAction $updateUserProfileActionAction,
    ) {}

    public function __invoke(UpdateUserRequest $request): JsonResponse
    {
        $userData = $request->sanitize([
            'name', 'gender', 'birth', 'username'
        ]);

        $profileData = $request->has('profile') 
            ? $request->sanitize([
                'profile.bio', 'profile.avatar', 'profile.cover_photo',
                'profile.location', 'profile.website', 'profile.phone',
                'profile.work', 'profile.education', 'profile.theme',
                'profile.status', 'profile.about',
            ])['profile'] 
            : null;

        // Let the Action handle all the logic
        $user = $this->updateUserProfileActionAction->run(
            $request->user_id, 
            $userData, 
            $profileData
        );

        return $this->success($user, UserTransformer::class)->respond();
    }
}