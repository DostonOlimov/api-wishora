<?php

namespace App\Containers\AppSection\Dream\Actions;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Containers\AppSection\Dream\Tasks\UpdateDreamTask;
use App\Containers\AppSection\Dream\UI\API\Requests\UpdateDreamRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class UpdateDreamAction extends ParentAction
{
    public function __construct(
        private readonly UpdateDreamTask $updateDreamTask,
    ) {
    }

    public function run(UpdateDreamRequest $request): Dream
    {
        $data = $request->sanitize([
            // add your request data here
        ]);

        return $this->updateDreamTask->run($data, $request->id);
    }
}
