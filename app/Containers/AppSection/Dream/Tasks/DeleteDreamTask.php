<?php

namespace App\Containers\AppSection\Dream\Tasks;

use App\Containers\AppSection\Dream\Data\Repositories\DreamRepository;
use App\Containers\AppSection\Dream\Events\DreamDeleted;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class DeleteDreamTask extends ParentTask
{
    public function __construct(
        private readonly DreamRepository $repository,
    ) {
    }

    public function run($id): bool
    {
        $result = $this->repository->delete($id);

        DreamDeleted::dispatch($result);

        return $result;
    }
}
