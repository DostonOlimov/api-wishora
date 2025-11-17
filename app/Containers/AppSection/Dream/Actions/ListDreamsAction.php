<?php

namespace App\Containers\AppSection\Dream\Actions;

use App\Containers\AppSection\Dream\Tasks\ListDreamsTask;
use App\Containers\AppSection\Dream\UI\API\Requests\ListDreamsRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class ListDreamsAction extends ParentAction
{
    public function __construct(
        private readonly ListDreamsTask $listDreamsTask,
    ) {
    }

    public function run(ListDreamsRequest $request): mixed
    {
        return $this->listDreamsTask->run();
    }
}
