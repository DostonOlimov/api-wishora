<?php

namespace App\Containers\AppSection\Dream\Tasks;

use App\Containers\AppSection\Dream\Data\Repositories\DreamRepository;
use App\Containers\AppSection\Dream\Events\DreamUpdated;
use App\Containers\AppSection\Dream\Models\Dream;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class UpdateDreamTask extends ParentTask
{
    public function __construct(
        private readonly DreamRepository $repository,
    ) {
    }

    public function run(array $data, $id): Dream
    {
        $dream = $this->repository->update($data, $id);

        DreamUpdated::dispatch($dream);

        return $dream;
    }
}
