<?php

namespace App\Containers\AppSection\User\UI\API\Transformers;

use App\Containers\AppSection\User\Models\UserProfile;
use App\Ship\Parents\Transformers\Transformer as ParentTransformer;

class UserProfileTransformer extends ParentTransformer
{
    public function transform(UserProfile $profile): array
    {
        return [
            'type' => $profile->getResourceKey(),
            'id' => $profile->getHashedKey(),
            'bio' => $profile->bio,
            'avatar' => $profile->avatar,
            'cover_photo' => $profile->cover_photo,
            'location' => $profile->location,
            'website' => $profile->website,
            'phone' => $profile->phone,
            'work' => $profile->work,
            'education' => $profile->education,
            'theme' => $profile->theme,
            'status' => $profile->status,
            'about' => $profile->about,
        ];
    }
}