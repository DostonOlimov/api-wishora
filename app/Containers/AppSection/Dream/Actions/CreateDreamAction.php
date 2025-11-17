<?php

namespace App\Containers\AppSection\Dream\Actions;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Containers\AppSection\Dream\Tasks\CreateDreamTask;
use App\Containers\AppSection\Dream\UI\API\Requests\CreateDreamRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class CreateDreamAction extends ParentAction
{
    public function __construct(
        private readonly CreateDreamTask $createDreamTask,
    ) {
    }

    public function run(CreateDreamRequest $request): Dream
    {
        $data = $request->sanitize([
            // add your request data here
        ]);

        return $this->createDreamTask->run($data);
    }
}
