<?php

namespace App\Containers\AppSection\User\Actions;

use App\Containers\AppSection\User\Models\User;
use App\Containers\AppSection\User\Tasks\CreateUserProfileTask;
use App\Containers\AppSection\User\Tasks\UpdateUserProfileTask;
use App\Containers\AppSection\User\Tasks\UpdateUserTask;
use App\Ship\Parents\Actions\Action as ParentAction;
use Illuminate\Support\Facades\DB;

final class UpdateUserProfileAction extends ParentAction
{
    public function __construct(
        private readonly UpdateUserTask $updateUserTask,
        private readonly UpdateUserProfileTask $updateUserProfileTask,
        private readonly CreateUserProfileTask $createUserProfileTask,
    ) {}

    public function run(int $userId, array $userData, ?array $profileData = null): User
    {
        return DB::transaction(function () use ($userId, $userData, $profileData) {
            // Update user
            $user = $this->updateUserTask->run($userId, $userData);

            // Handle profile if data provided
            if ($profileData !== null) {
                if ($user->profile) {
                    $this->updateUserProfileTask->run($profileData, $user->profile->id);
                } else {
                    $this->createUserProfileTask->run([...$profileData, 'user_id' => $user->id]);
                }
                
                $user->load('profile');
            }

            return $user;
        });
    }
}
