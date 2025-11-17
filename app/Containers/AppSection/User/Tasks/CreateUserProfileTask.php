<?php

namespace App\Containers\AppSection\User\Tasks;

use App\Containers\AppSection\User\Data\Repositories\UserProfileRepository;
use App\Containers\AppSection\User\Models\UserProfile;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class CreateUserProfileTask extends ParentTask
{
    public function __construct(
        private readonly UserProfileRepository $repository,
    ) {
    }

    public function run(array $data): UserProfile
    {
        return $this->repository->create($data);
    }
}
