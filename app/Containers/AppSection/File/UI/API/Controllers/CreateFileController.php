<?php

namespace App\Containers\AppSection\File\UI\API\Controllers;

use App\Containers\AppSection\File\Actions\CreateFileAction;
use App\Containers\AppSection\File\UI\API\Requests\CreateFileRequest;
use App\Ship\Exceptions\CreateResourceFailedException;
use App\Ship\Parents\Controllers\ApiController;
use Flugg\Responder\Http\Responses\SuccessResponseBuilder;

class CreateFileController extends ApiController
{
    public function __construct(
        private readonly CreateFileAction $action,
    )
    {
    }


    /**
     * @throws CreateResourceFailedException
     */
    public function __invoke(CreateFileRequest $request): SuccessResponseBuilder
    {
        $res = $this->action->run($request->validated());
        return $this->success($res);
    }
}
