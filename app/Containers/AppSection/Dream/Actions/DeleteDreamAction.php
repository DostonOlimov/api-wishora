<?php

namespace App\Containers\AppSection\Dream\Actions;

use App\Containers\AppSection\Dream\Tasks\DeleteDreamTask;
use App\Containers\AppSection\Dream\UI\API\Requests\DeleteDreamRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class DeleteDreamAction extends ParentAction
{
    public function __construct(
        private readonly DeleteDreamTask $deleteDreamTask,
    ) {
    }

    public function run(DeleteDreamRequest $request): bool
    {
        return $this->deleteDreamTask->run($request->id);
    }
}
