<?php

namespace App\Containers\AppSection\Dream\Actions;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Containers\AppSection\Dream\Tasks\FindDreamByIdTask;
use App\Containers\AppSection\Dream\UI\API\Requests\FindDreamByIdRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class FindDreamByIdAction extends ParentAction
{
    public function __construct(
        private readonly FindDreamByIdTask $findDreamByIdTask,
    ) {
    }

    public function run(FindDreamByIdRequest $request): Dream
    {
        return $this->findDreamByIdTask->run($request->id);
    }
}
