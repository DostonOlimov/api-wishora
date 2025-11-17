<?php

namespace App\Containers\AppSection\Dream\Tasks;

use App\Containers\AppSection\Dream\Data\Repositories\DreamRepository;
use App\Containers\AppSection\Dream\Events\DreamsListed;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class ListDreamsTask extends ParentTask
{
    public function __construct(
        private readonly DreamRepository $repository,
    ) {
    }

    public function run(): mixed
    {
        $result = $this->repository->addRequestCriteria()->paginate();

        DreamsListed::dispatch($result);

        return $result;
    }
}
