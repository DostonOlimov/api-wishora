<?php

namespace App\Containers\AppSection\User\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\User\Actions\UpdateUserAction;
use App\Containers\AppSection\User\UI\API\Requests\UpdateUserRequest;
use App\Containers\AppSection\User\UI\API\Transformers\UserTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class UpdateUserController extends ApiController
{
    public function __invoke(UpdateUserRequest $request, UpdateUserAction $action): JsonResponse
    {
        // Extract user data
        $userData = $request->sanitize([
            'name',
            'gender',
            'birth',
            'password' => $request->new_password,
        ]);

        // Update the user
        $user = $action->run($request->user_id, $userData);

        // Update profile data if provided
        if ($request->has('profile')) {
            $profileData = $request->sanitize([
                'profile.bio',
                'profile.avatar',
                'profile.cover_photo',
                'profile.location',
                'profile.website',
                'profile.phone',
                'profile.work',
                'profile.education',
                'profile.theme',
                'profile.status',
                'profile.about',
            ]);

            // Clean up the profile data keys (remove 'profile.' prefix)
            $cleanProfileData = [];
            foreach ($profileData as $key => $value) {
                $cleanKey = str_replace('profile.', '', $key);
                $cleanProfileData[$cleanKey] = $value;
            }

            // Create or update the profile
            if ($user->profile) {
                $user->profile->update($cleanProfileData);
            } else {
                $user->profile()->create($cleanProfileData);
            }
            
            // Refresh the user with the profile
            $user->load('profile');
        }

        return Response::create($user, UserTransformer::class)->ok();
    }
}