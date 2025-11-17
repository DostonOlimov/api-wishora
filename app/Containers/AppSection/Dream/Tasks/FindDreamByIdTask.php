<?php

namespace App\Containers\AppSection\Dream\Tasks;

use App\Containers\AppSection\Dream\Data\Repositories\DreamRepository;
use App\Containers\AppSection\Dream\Events\DreamRequested;
use App\Containers\AppSection\Dream\Models\Dream;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class FindDreamByIdTask extends ParentTask
{
    public function __construct(
        private readonly DreamRepository $repository,
    ) {
    }

    public function run($id): Dream
    {
        $dream = $this->repository->findOrFail($id);

        DreamRequested::dispatch($dream);

        return $dream;
    }
}
