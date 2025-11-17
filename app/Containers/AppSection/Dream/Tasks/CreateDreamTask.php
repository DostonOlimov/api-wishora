<?php

namespace App\Containers\AppSection\Dream\Tasks;

use App\Containers\AppSection\Dream\Data\Repositories\DreamRepository;
use App\Containers\AppSection\Dream\Events\DreamCreated;
use App\Containers\AppSection\Dream\Models\Dream;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class CreateDreamTask extends ParentTask
{
    public function __construct(
        private readonly DreamRepository $repository,
    ) {
    }

    public function run(array $data): Dream
    {
        $dream = $this->repository->create($data);

        DreamCreated::dispatch($dream);

        return $dream;
    }
}
