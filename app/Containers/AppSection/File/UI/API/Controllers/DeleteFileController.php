<?php

namespace App\Containers\AppSection\File\UI\API\Controllers;

use App\Containers\AppSection\File\Actions\CreateFileAction;
use App\Containers\AppSection\File\Actions\DeleteFileAction;
use App\Containers\AppSection\File\UI\API\Requests\CreateFileRequest;
use App\Containers\AppSection\File\UI\API\Requests\DeleteFileRequest;
use App\Ship\Exceptions\CreateResourceFailedException;
use App\Ship\Parents\Controllers\ApiController;
use Flugg\Responder\Http\Responses\SuccessResponseBuilder;

class DeleteFileController extends ApiController
{
    public function __construct(
        private readonly DeleteFileAction $action,
    )
    {
    }


    /**
     * @throws CreateResourceFailedException
     */
    public function __invoke(DeleteFileRequest $request): SuccessResponseBuilder
    {
        $this->action->run($request->code);
        return $this->success([]);
    }
}
