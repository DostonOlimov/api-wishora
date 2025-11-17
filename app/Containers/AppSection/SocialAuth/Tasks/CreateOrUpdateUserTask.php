<?php

namespace App\Containers\AppSection\SocialAuth\Tasks;

use App\Containers\AppSection\User\Data\Repositories\UserRepository;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Tasks\Task as ParentTask;
use Illuminate\Support\Str;

final class CreateOrUpdateUserTask extends ParentTask
{
    public function __construct(
        private readonly UserRepository $repository,
    ) {
    }

    public function run($googleUser): User
    {
        $userData = [
            'name' => $googleUser->getName() ?? $googleUser->getNickname() ?? 'google_user',
            'password' => bcrypt(Str::random(24)), // random password
            'birth' => $googleUser->getBirthday(),
            'gender' => $googleUser->getGender(),
        ];

        // Create or update the user
        $user = $this->repository->firstOrCreate(
            ['email' => $googleUser->getEmail()],
            $userData
        );

        // If the user doesn't have a username, generate one
        if (is_null($user->username)) {
            $user->assignUsername();
        }

        return $user;
    }
}